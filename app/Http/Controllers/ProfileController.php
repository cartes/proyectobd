<?php

namespace App\Http\Controllers;

use App\Models\ProfileDetail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController
{
    public function show(Request $request, ?User $user = null)
    {
        // Si no se pasa un usuario, mostrar el perfil del usuario autenticado
        if (! $user) {
            $user = Auth::user();
        }

        $authUser = Auth::user();

        abort_if($user->account_deleted_at !== null, 404);

        // Verifica si hay match (para lógica posterior)
        $hasMatch = $user->id !== $authUser->id && $authUser->hasMatchWith($user);

        // Registrar visita si no es el mismo usuario
        if ($authUser && $user->id !== $authUser->id) {
            \App\Models\ProfileView::create([
                'viewer_id' => $authUser->id,
                'viewed_id' => $user->id,
            ]);
        }

        $user->load(['profileDetail', 'country']);

        if (! $user->profileDetail) {
            $user->profileDetail()->create([]);
            $user->load('profileDetail');
        }

        $options = [
            'bodyTypes' => ProfileDetail::bodyTypes(),
            'relationshipStatuses' => ProfileDetail::relationshipStatuses(),
            'childrenOptions' => ProfileDetail::childrenOptions(),
            'educationLevels' => ProfileDetail::educationLevels(),
            'incomeRanges' => ProfileDetail::incomeRanges(),
            'availabilityOptions' => ProfileDetail::availabilityOptions(),
            'interestsOptions' => ProfileDetail::interestsOptions(),
            'industries' => ProfileDetail::industries(),
            'companySizes' => ProfileDetail::companySizes(),
            'travelFrequencies' => ProfileDetail::travelFrequencies(),
            'mentorshipAreasOptions' => ProfileDetail::mentorshipAreasOptions(),
            'personalStyles' => ProfileDetail::personalStyles(),
            'fitnessLevels' => ProfileDetail::fitnessLevels(),
        ];

        $isOwnProfile = $user->id === $authUser->id;

        // ✅ PERFILES PRIVADOS: Si es privado y no hay match, vista restringida
        $isRestricted = false;
        if (! $isOwnProfile && $user->profileDetail->is_private && ! $hasMatch) {
            $isRestricted = true;
        }

        // ✅ PERMISOS DE VISIÓN (El que ve debe ser de pago para ver Redes Sociales)
        // Los contactos de una Sugar Baby solo los ve un Sugar Daddy de pago.
        $viewerFeatures = app(\App\Services\SubscriptionService::class)->getUserFeatures($authUser);
        $viewerIsPaid = $viewerFeatures['share_data'] || $authUser->isPremium();
        $canSeeSocial = $user->user_type === 'sugar_baby'
            ? ($authUser->isSugarDaddy() && $viewerIsPaid)
            : $viewerIsPaid;

        // El WhatsApp solo lo pueden compartir los Babies (por ahora)
        $canSeeWhatsapp = $canSeeSocial && $user->user_type === 'sugar_baby';

        if ($user->user_type === 'sugar_daddy') {
            return view('profile.sugar-daddy.show', compact('user', 'options', 'isOwnProfile', 'isRestricted', 'hasMatch'))
                ->with('canSeeInstagram', $canSeeSocial);
        } else {
            return view('profile.sugar-baby.show', compact('user', 'options', 'isOwnProfile', 'isRestricted', 'hasMatch'))
                ->with('canSeeInstagram', $canSeeSocial)
                ->with('canSeeWhatsapp', $canSeeWhatsapp);
        }
    }

    public function edit()
    {
        $user = Auth::user()->load('profileDetail', 'photos', 'country');

        if (! $user->profileDetail) {
            $user->profileDetail()->create([]);
            $user->load('profileDetail');
        }

        // Opciones comunes
        $bodyTypes = ProfileDetail::bodyTypes();
        $relationshipStatuses = ProfileDetail::relationshipStatuses();
        $childrenOptions = ProfileDetail::childrenOptions();
        $educationLevels = ProfileDetail::educationLevels();
        $incomeRanges = ProfileDetail::incomeRanges();
        $availabilityOptions = ProfileDetail::availabilityOptions();
        $interestsOptions = ProfileDetail::interestsOptions();

        // Opciones específicas para Sugar Daddy
        $industries = ProfileDetail::industries();
        $companySizes = ProfileDetail::companySizes();
        $travelFrequencies = ProfileDetail::travelFrequencies();
        $mentorshipAreasOptions = ProfileDetail::mentorshipAreasOptions();

        $personalStyles = ProfileDetail::personalStyles();
        $fitnessLevels = ProfileDetail::fitnessLevels();

        // Obtener features del usuario
        $features = app(\App\Services\SubscriptionService::class)->getUserFeatures($user);
        $hasPrivateProfilePlan = $features['private_profiles'] ?? false;

        // Obtener el plan de perfil privado para el link de suscripción
        $privateProfilePlan = \App\Models\SubscriptionPlan::where('slug', 'private-profile')->first();

        // Redirigir según el tipo de usuario
        if ($user->user_type === 'sugar_daddy') {
            return view('profile.sugar-daddy.edit', compact(
                'user',
                'bodyTypes',
                'relationshipStatuses',
                'childrenOptions',
                'educationLevels',
                'incomeRanges',
                'availabilityOptions',
                'interestsOptions',
                'industries',
                'companySizes',
                'travelFrequencies',
                'mentorshipAreasOptions',
                'hasPrivateProfilePlan',
                'privateProfilePlan'
            ));
        } else {
            return view('profile.sugar-baby.edit', compact(
                'user',
                'bodyTypes',
                'relationshipStatuses',
                'childrenOptions',
                'educationLevels',
                'availabilityOptions',
                'interestsOptions',
                'personalStyles',
                'fitnessLevels',
                'hasPrivateProfilePlan',
                'privateProfilePlan'
            ));
        }
    }

    public function update(\App\Http\Requests\UpdateProfileRequest $request)
    {
        $user = Auth::user();

        $user->updateProfile($request->validated());

        return redirect()->route('profile.show')
            ->with('success', '¡Perfil actualizado exitosamente! ✨');
    }
}
