<?php

namespace App\Http\Controllers;

use App\Models\ProfileDetail;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class PublicProfileController extends Controller
{
    /**
     * Perfil "lite" público de una Sugar Baby: solo foto principal aprobada y datos básicos.
     * Usuarios autenticados van al perfil completo (con sus permisos según plan).
     */
    public function show(User $user)
    {
        if (Auth::check()) {
            return redirect()->route('profile.show', $user);
        }

        $user->load(['profileDetail', 'approvedPrimaryPhoto', 'country', 'cityModel']);

        abort_unless(
            $user->user_type === 'sugar_baby'
                && $user->is_active
                && $user->show_on_public_pages
                && ! ($user->profileDetail?->is_private ?? false),
            404
        );

        // Tras iniciar sesión / registrarse, volver al perfil completo
        session()->put('url.intended', route('profile.show', $user));

        $interestsOptions = ProfileDetail::interestsOptions();

        return view('profile.public-lite', compact('user', 'interestsOptions'));
    }
}
