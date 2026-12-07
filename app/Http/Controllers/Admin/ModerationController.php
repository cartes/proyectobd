<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\AdminDirectMessageMail;
use App\Models\BlockedWord;
use App\Models\Report;
use App\Models\User;
use App\Models\UserAction;
use App\Notifications\AdminMessageNotification;
use App\Services\ModerationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class ModerationController extends Controller
{
    public function __construct(
        private ModerationService $moderationService
    ) {}

    // Listar reportes
    public function reports(Request $request)
    {
        $query = Report::with(['reporter', 'reportedUser', 'message', 'conversation'])
            ->latest();

        // Filtros
        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->type) {
            $query->where('type', $request->type);
        }

        if ($request->reason) {
            $query->where('reason', $request->reason);
        }

        $reports = $query->paginate(20);

        return view('admin.moderation.reports', compact('reports'));
    }

    // Ver detalle de reporte
    public function showReport(Report $report)
    {
        $report->load(['reporter', 'reportedUser', 'message.conversation', 'reviewedBy']);

        // Historial del usuario reportado
        $userHistory = Report::where('reported_user_id', $report->reported_user_id)
            ->with('reporter')
            ->latest()
            ->take(10)
            ->get();

        $userActions = UserAction::where('user_id', $report->reported_user_id)
            ->latest()
            ->take(5)
            ->get();

        return view('admin.moderation.report-detail', compact('report', 'userHistory', 'userActions'));
    }

    // Procesar reporte
    public function processReport(Request $request, Report $report)
    {
        $request->validate([
            'action' => 'required|in:dismiss,warn,suspend,ban',
            'notes' => 'nullable|string|max:1000',
            'days' => 'required_if:action,suspend|integer|min:1|max:365',
        ]);

        $adminId = auth()->id();

        // Ejecutar acción
        switch ($request->action) {
            case 'dismiss':
                $report->update([
                    'status' => 'dismissed',
                    'reviewed_by' => $adminId,
                    'admin_notes' => $request->notes,
                    'reviewed_at' => now(),
                ]);
                break;

            case 'warn':
                $this->moderationService->warnUser(
                    $report->reported_user_id,
                    "Admin warning: {$request->notes}"
                );
                $report->markAsReviewed($adminId, $request->notes);
                break;

            case 'suspend':
                $this->moderationService->suspendUser(
                    $report->reported_user_id,
                    $request->days,
                    "Admin suspension: {$request->notes}"
                );
                $report->update([
                    'status' => 'resolved',
                    'reviewed_by' => $adminId,
                    'admin_notes' => $request->notes,
                    'reviewed_at' => now(),
                ]);
                break;

            case 'ban':
                $this->moderationService->banUser(
                    $report->reported_user_id,
                    "Admin ban: {$request->notes}",
                    $adminId
                );
                $report->update([
                    'status' => 'resolved',
                    'reviewed_by' => $adminId,
                    'admin_notes' => $request->notes,
                    'reviewed_at' => now(),
                ]);
                break;
        }

        return redirect()->route('admin.moderation.reports')
            ->with('success', 'Reporte procesado exitosamente');
    }

    // Gestión de palabras bloqueadas
    public function blockedWords()
    {
        $words = BlockedWord::orderBy('severity', 'desc')
            ->orderBy('word')
            ->paginate(50);

        return view('admin.moderation.blocked-words', compact('words'));
    }

    // Agregar palabra bloqueada
    public function storeBlockedWord(Request $request)
    {
        $request->validate([
            'word' => 'required|string|unique:blocked_words,word',
            'severity' => 'required|in:low,medium,high',
        ]);

        BlockedWord::create([
            'word' => strtolower(trim($request->word)),
            'severity' => $request->severity,
            'is_active' => true,
        ]);

        return redirect()->route('admin.moderation.blocked-words')
            ->with('success', 'Palabra bloqueada agregada');
    }

    // Eliminar palabra bloqueada
    public function destroyBlockedWord(BlockedWord $word)
    {
        $word->delete();

        return redirect()->route('admin.moderation.blocked-words')
            ->with('success', 'Palabra eliminada');
    }

    // Gestión de usuarios
    public function users(Request $request)
    {
        $query = User::with(['country'])->withCount(['sentMessages', 'receivedMessages'])
            ->latest();

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                    ->orWhere('email', 'like', "%{$request->search}%");
            });
        }

        if ($request->user_type) {
            $query->where('user_type', $request->user_type);
        }

        if ($request->has('country_id')) {
            if ($request->country_id === 'none') {
                $query->whereNull('country_id');
            } elseif ($request->country_id) {
                $query->where('country_id', $request->country_id);
            }
        }

        if ($request->status === 'suspended') {
            $query->whereHas('actions', function ($q) {
                $q->where('action_type', 'suspension')->active();
            });
        } elseif ($request->status === 'banned') {
            $query->whereHas('actions', function ($q) {
                $q->where('action_type', 'ban')->active();
            });
        } elseif ($request->status === 'pending_verification') {
            $query->where('is_verified', false);
        }

        $users = $query->paginate(20);

        // System-wide counts for the summary header
        $activeCount = User::where('is_active', true)->count();
        $bannedCount = User::whereHas('actions', function ($q) {
            $q->where('action_type', 'ban')->active();
        })->count();

        $countries = \App\Models\Country::active()->orderBy('name')->get();

        return view('admin.moderation.users', compact('users', 'activeCount', 'bannedCount', 'countries'));
    }

    // Ver detalle de usuario
    public function showUser(User $user)
    {
        $user->loadCount(['sentMessages', 'receivedMessages']);
        $user->load([
            'photos' => function ($q) {
                $q->orderBy('order', 'asc');
            },
            'profileDetail',
            'country',
        ]);

        $reports = $user->reports()->with('reporter')->latest()->paginate(5);
        $actions = $user->actions()->latest()->paginate(5);
        $countries = \App\Models\Country::orderBy('name')->get();

        return view('admin.moderation.user-detail', compact('user', 'reports', 'actions', 'countries'));
    }

    public function changeCountry(Request $request, User $user)
    {
        $request->validate([
            'country_id' => 'required|exists:countries,id',
        ]);

        $oldCountryId = $user->country_id;
        $user->update(['country_id' => $request->country_id]);

        \App\Models\AdminAuditLog::create([
            'admin_id' => auth()->id(),
            'action_type' => 'change_country',
            'auditable_id' => $user->id,
            'auditable_type' => User::class,
            'old_values' => ['country_id' => $oldCountryId],
            'new_values' => ['country_id' => $user->country_id],
            'ip_address' => $request->ip(),
        ]);

        return redirect()->back()->with('success', 'País actualizado correctamente.');
    }

    // Acciones directas sobre usuarios
    public function userAction(Request $request, User $user)
    {
        $request->validate([
            'action' => 'required|in:warn,suspend,ban,unban',
            'reason' => 'required|string|max:500',
            'days' => 'required_if:action,suspend|integer|min:1|max:365',
        ]);

        $adminId = auth()->id();

        switch ($request->action) {
            case 'warn':
                $this->moderationService->warnUser($user->id, $request->reason);
                break;

            case 'suspend':
                $this->moderationService->suspendUser($user->id, $request->days, $request->reason);
                break;

            case 'ban':
                $this->moderationService->banUser($user->id, $request->reason, $adminId);
                break;

            case 'unban':
                UserAction::where('user_id', $user->id)
                    ->active()
                    ->update(['is_active' => false, 'resolved_at' => now()]);
                $user->update(['is_active' => true]);
                break;
        }

        return redirect()->back()
            ->with('success', 'Acción ejecutada exitosamente');
    }

    // Toggle verification status
    public function toggleVerification(User $user)
    {
        $user->update([
            'is_verified' => ! $user->is_verified,
        ]);

        $status = $user->is_verified ? 'verificado' : 'desverificado';

        return redirect()->back()->with('success', "Usuario {$status} correctamente.");
    }

    // Change user role (type)
    public function changeRole(Request $request, User $user)
    {
        $request->validate([
            'user_type' => 'required|in:sugar_daddy,sugar_baby',
        ]);

        $oldType = $user->user_type;
        $user->update([
            'user_type' => $request->user_type,
        ]);

        \App\Models\AdminAuditLog::create([
            'admin_id' => auth()->id(),
            'action_type' => 'change_role',
            'auditable_id' => $user->id,
            'auditable_type' => User::class,
            'old_values' => ['user_type' => $oldType],
            'new_values' => ['user_type' => $user->user_type],
            'ip_address' => $request->ip(),
        ]);

        return redirect()->back()->with('success', 'Tipo de usuario actualizado.');
    }

    // Toggle manual premium status
    public function togglePremium(Request $request, User $user)
    {
        $request->validate([
            'is_premium' => 'required|boolean',
            'premium_until' => 'nullable|date|after:now',
            'reason' => 'required|string|max:500',
        ]);

        $oldValues = [
            'is_premium' => $user->is_premium,
            'premium_until' => $user->premium_until,
        ];

        $user->forceFill([
            'is_premium' => $request->is_premium,
            'premium_until' => $request->is_premium ? ($request->premium_until ?? now()->addMonth()) : null,
        ])->save();

        \App\Models\AdminAuditLog::create([
            'admin_id' => auth()->id(),
            'action_type' => 'toggle_premium',
            'auditable_id' => $user->id,
            'auditable_type' => User::class,
            'old_values' => $oldValues,
            'new_values' => [
                'is_premium' => $user->is_premium,
                'premium_until' => $user->premium_until,
            ],
            'reason' => $request->reason,
            'ip_address' => $request->ip(),
        ]);

        $status = $user->is_premium ? 'activada' : 'desactivada';

        return redirect()->back()->with('success', "Suscripción Premium {$status} exitosamente.");
    }

    // Toggle manual private profile status
    public function togglePrivateProfile(User $user)
    {
        $user->load('profileDetail');

        if (! $user->profileDetail) {
            $user->profileDetail()->create();
        }

        $isPrivate = ! ($user->profileDetail->is_private ?? false);

        $user->profileDetail->update([
            'is_private' => $isPrivate,
        ]);

        $status = $isPrivate ? 'privado' : 'público';

        return redirect()->back()->with('success', "Perfil marcado como {$status} exitosamente.");
    }

    // Update user profile data (admin override)
    public function updateUserProfile(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'bio' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
            'birth_date' => [$user->birth_date ? 'required' : 'nullable', 'date', 'before:-18 years'],
            'gender' => 'nullable|in:male,female,other',
            'occupation' => 'nullable|string|max:100',
            'education' => 'nullable|string',
            'income_range' => 'nullable|string',
            'availability' => 'nullable|string',
        ]);

        $oldValues = $user->only(['name', 'bio', 'city', 'birth_date', 'gender']);

        $userFields = array_intersect_key($validated, array_flip(['name', 'bio', 'city', 'birth_date', 'gender']));
        $detailFields = array_diff_key($validated, $userFields);

        $user->update($userFields);

        if (! empty($detailFields)) {
            $user->load('profileDetail');
            if (! $user->profileDetail) {
                $user->profileDetail()->create($detailFields);
            } else {
                $user->profileDetail->update($detailFields);
            }
        }

        \App\Models\AdminAuditLog::create([
            'admin_id' => auth()->id(),
            'action_type' => 'update_profile',
            'auditable_id' => $user->id,
            'auditable_type' => User::class,
            'old_values' => $oldValues,
            'new_values' => $validated,
            'ip_address' => $request->ip(),
        ]);

        return redirect()->back()->with('success', 'Perfil del usuario actualizado correctamente.');
    }

    // Eliminar usuario
    public function destroyUser(Request $request, User $user)
    {
        if (auth()->id() === $user->id) {
            return redirect()->back()->with('error', 'No puedes eliminar tu propia cuenta de administrador.');
        }

        $userName = $user->name;
        $userEmail = $user->email;
        $reason = $request->input('reason', 'Eliminación manual por super-admin');

        // 1. Registrar auditoría del admin antes de eliminar
        \App\Models\AdminAuditLog::create([
            'admin_id' => auth()->id(),
            'action_type' => 'delete_user',
            'auditable_id' => $user->id,
            'auditable_type' => User::class,
            'old_values' => [
                'id' => $user->id,
                'name' => $userName,
                'email' => $userEmail,
                'user_type' => $user->user_type,
            ],
            'new_values' => null,
            'reason' => $reason,
            'ip_address' => $request->ip(),
        ]);

        // 2. Limpiar archivos de fotos en storage
        try {
            $storagePath = $user->getStoragePath();
            if (Storage::disk('public')->exists($storagePath)) {
                Storage::disk('public')->deleteDirectory($storagePath);
            }
        } catch (\Throwable $e) {
            \Log::error("Error limpiando almacenamiento al eliminar usuario {$user->id}: ".$e->getMessage());
        }

        // 3. Limpiar notificaciones polimórficas asociadas
        try {
            $user->notifications()->delete();
        } catch (\Throwable $e) {
            // Ignorar si falla
        }

        // 4. Eliminar el usuario (las FK con cascade eliminan perfiles, fotos, mensajes, etc.)
        $user->delete();

        return redirect()->route('admin.moderation.users')
            ->with('success', "Usuario \"{$userName}\" ({$userEmail}) eliminado correctamente.");
    }

    // Enviar mensaje al usuario (Email y Notificación)
    public function sendMessage(Request $request, User $user)
    {
        $validated = $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:3000',
            'action_url' => 'nullable|string|max:500',
            'action_text' => 'nullable|string|max:100',
            'template_key' => 'nullable|string|max:50',
        ]);

        $subject = trim($validated['subject']);
        $messageBody = trim($validated['message']);
        $actionUrl = ! empty($validated['action_url']) ? trim($validated['action_url']) : null;
        $actionText = ! empty($validated['action_text']) ? trim($validated['action_text']) : null;

        // 1. Enviar correo electrónico
        try {
            Mail::to($user->email)->send(new AdminDirectMessageMail(
                $user,
                $subject,
                $messageBody,
                $actionUrl,
                $actionText
            ));
        } catch (\Throwable $e) {
            \Log::error("Error enviando email a usuario {$user->id}: ".$e->getMessage());

            return redirect()->back()->with('error', 'Error al enviar el correo al usuario: '.$e->getMessage());
        }

        // 2. Enviar notificación interna en base de datos
        try {
            $user->notify(new AdminMessageNotification(
                $subject,
                $messageBody,
                $actionUrl
            ));
        } catch (\Throwable $e) {
            \Log::warning("Error creando notificación interna para usuario {$user->id}: ".$e->getMessage());
        }

        // 3. Registrar auditoría del admin
        \App\Models\AdminAuditLog::create([
            'admin_id' => auth()->id(),
            'action_type' => 'send_admin_message',
            'auditable_id' => $user->id,
            'auditable_type' => User::class,
            'old_values' => null,
            'new_values' => [
                'subject' => $subject,
                'message_preview' => substr($messageBody, 0, 150),
                'template_key' => $request->input('template_key', 'custom'),
            ],
            'reason' => 'Mensaje administrativo directo',
            'ip_address' => $request->ip(),
        ]);

        return redirect()->back()->with('success', "Mensaje enviado exitosamente a {$user->name} ({$user->email}).");
    }
}
