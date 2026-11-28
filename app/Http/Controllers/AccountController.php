<?php

namespace App\Http\Controllers;

use App\Services\AccountDeletionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AccountController extends Controller
{
    public function destroy(Request $request, AccountDeletionService $deletion)
    {
        $request->validateWithBag('accountDeletion', [
            'delete_password' => ['required', 'current_password'],
        ], [
            'delete_password.current_password' => 'La contraseña no es correcta.',
        ]);

        $user = Auth::user();
        abort_if($user->role === 'admin', 403, 'Las cuentas de administrador no se eliminan desde aquí.');

        $result = $deletion->delete($user);

        if (! $result['success']) {
            return back()->withErrors(['delete_password' => $result['error']], 'accountDeletion');
        }

        // Cerrar sesión sin Auth::logout() para no reescribir el remember_token de la cuenta borrada
        Auth::guard('web')->logoutCurrentDevice();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('welcome')->with('success', 'Tu cuenta fue eliminada.');
    }
}
