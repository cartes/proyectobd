<?php

namespace App\Services;

use App\Models\PaymentAuditLog;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Eliminación de cuenta solicitada por el propio usuario.
 *
 * Borra los datos personales y el contenido, pero anonimiza (no elimina) la fila del usuario
 * para conservar el historial de pagos, reportes y auditoría.
 */
class AccountDeletionService
{
    public function __construct(protected MercadoPagoService $mpService) {}

    /**
     * @return array{success: bool, error?: string}
     */
    public function delete(User $user): array
    {
        // 1. Cancelar cobros recurrentes ANTES de borrar nada
        if (! $this->cancelSubscriptions($user)) {
            return [
                'success' => false,
                'error' => 'No pudimos cancelar tu suscripción en Mercado Pago, así que tu cuenta no fue eliminada. '
                    .'Inténtalo nuevamente o escríbenos a '.config('legal.support_email').'.',
            ];
        }

        $storagePath = $user->getStoragePath();
        $email = $user->email;

        DB::transaction(function () use ($user, $email) {
            if ($user->is_premium) {
                PaymentAuditLog::logPaymentEvent(
                    'premium_removed_account_deletion',
                    'success',
                    $user,
                    payload: ['premium_until' => $user->premium_until?->toIso8601String()]
                );
            }

            // 2. Contenido e interacciones
            DB::table('messages')->where('sender_id', $user->id)->orWhere('receiver_id', $user->id)->delete();
            DB::table('conversations')->where('user_one_id', $user->id)->orWhere('user_two_id', $user->id)->delete();
            DB::table('likes')->where('user_id', $user->id)->orWhere('liked_user_id', $user->id)->delete();
            DB::table('profile_views')->where('viewer_id', $user->id)->orWhere('viewed_id', $user->id)->delete();
            DB::table('profile_photos')->where('user_id', $user->id)->delete();
            // Borrado físico: ProfileDetail y ProfilePhoto usan SoftDeletes
            DB::table('profile_details')->where('user_id', $user->id)->delete();
            $user->paymentMethods()->delete();
            $user->notifications()->delete();

            DB::table('password_reset_tokens')->where('email', $email)->delete();
            if (Schema::hasTable('sessions')) {
                DB::table('sessions')->where('user_id', $user->id)->delete();
            }

            // 3. Anonimizar la cuenta
            $user->forceFill([
                'name' => 'Cuenta eliminada',
                'email' => "deleted-{$user->id}@deleted.invalid",
                'password' => Hash::make(Str::random(40)),
                'remember_token' => null,
                'email_verified_at' => null,
                'gender' => null,
                'birth_date' => null,
                'city' => null,
                'city_id' => null,
                'country_id' => null,
                'bio' => null,
                'is_active' => false,
                'is_verified' => false,
                'is_premium' => false,
                'premium_until' => null,
                'auto_renew' => false,
                'payment_preferences' => null,
                'show_on_public_pages' => false,
                'account_deleted_at' => now(),
            ])->save();
        });

        // 4. Archivos (fuera de la transacción: no se pueden revertir)
        try {
            Storage::disk('public')->deleteDirectory($storagePath);
        } catch (\Throwable $e) {
            Log::error('Error eliminando fotos de cuenta borrada', ['user_id' => $user->id, 'error' => $e->getMessage()]);
        }

        return ['success' => true];
    }

    protected function cancelSubscriptions(User $user): bool
    {
        $subscriptions = $user->subscriptions()
            ->whereIn('status', ['active', 'authorized', 'pending', 'paused'])
            ->get();

        foreach ($subscriptions as $subscription) {
            if ($subscription->mp_preapproval_id) {
                $result = $this->mpService->cancelPreApproval($subscription->mp_preapproval_id);

                // 404: no existe como cobro recurrente en Mercado Pago, no hay nada que cancelar
                if (! $result['success'] && ($result['http_code'] ?? null) !== 404) {
                    PaymentAuditLog::logPaymentEvent(
                        'subscription_cancelled',
                        'error',
                        $user,
                        payload: ['subscription_id' => $subscription->id, 'reason' => 'account_deletion'],
                        errorMessage: $result['error'] ?? null
                    );

                    return false;
                }
            }

            $subscription->update(['status' => 'cancelled', 'cancelled_at' => now()]);

            PaymentAuditLog::logPaymentEvent(
                'subscription_cancelled',
                'success',
                $user,
                payload: ['subscription_id' => $subscription->id, 'reason' => 'account_deletion']
            );
        }

        return true;
    }
}
