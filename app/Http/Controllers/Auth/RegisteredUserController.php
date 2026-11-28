<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\ProfilePhoto;
use App\Models\User;
use App\Services\ImageOptimizationService;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(Request $request, \App\Services\GeoLocationService $geoService): View
    {
        $countries = \App\Models\Country::active()->orderBy('name')->get();
        $preferredUserType = in_array($request->query('role'), ['sugar_daddy', 'sugar_baby'], true)
            ? $request->query('role')
            : 'sugar_baby';

        // Detectar país por IP
        $detectedCountryCode = $geoService->getCountryCodeFromIp($request->ip());
        $defaultCountry = null;

        if ($detectedCountryCode) {
            $defaultCountry = $countries->firstWhere('iso_code', $detectedCountryCode);
        }

        // Fallback a Chile si no se detecta (o primer de la lista)
        // $defaultCountryId = $defaultCountry ? $defaultCountry->id : ($countries->firstWhere('iso_code', 'CL')?->id ?? null);
        $defaultCountryId = $defaultCountry?->id;

        return view('auth.register', compact('countries', 'defaultCountryId', 'preferredUserType'));
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request, ImageOptimizationService $imageService): RedirectResponse
    {
        $isSugarBaby = $request->input('user_type') === 'sugar_baby';

        $request->validate([
            'name' => ['required', 'string', 'max:255', 'regex:/^[\pL\pM\pN .\'-]+$/u'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'user_type' => ['required', 'in:sugar_daddy,sugar_baby'],
            'gender' => ['required', 'in:male,female,other'],
            'birth_date' => ['required', 'date', 'before:-18 years'],
            'country_id' => ['required', 'exists:countries,id'],
            'city_id' => ['nullable', 'exists:cities,id'],
            'city' => ['nullable', 'string', 'max:255'],
            'photo' => [
                $isSugarBaby ? 'required' : 'nullable',
                'image',
                'mimes:'.implode(',', ProfilePhoto::ALLOWED_TYPES),
                'max:'.ProfilePhoto::MAX_FILE_SIZE,
            ],
            'accept_terms' => ['accepted'],
            'show_on_public_pages' => ['nullable', 'boolean'],
        ], [
            'accept_terms.accepted' => 'Debes aceptar los Términos y la Política de Privacidad para registrarte.',
            'photo.required' => 'Es obligatorio subir al menos una foto de perfil para registrarte como Sugar Baby.',
            'photo.image' => 'El archivo seleccionado debe ser una imagen válida.',
            'photo.mimes' => 'La foto debe ser en formato: '.implode(', ', ProfilePhoto::ALLOWED_TYPES).'.',
            'photo.max' => 'La foto no debe superar los 20MB.',
        ]);

        $user = DB::transaction(function () use ($request, $imageService) {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'user_type' => $request->user_type,
                'country_id' => $request->country_id,
                'city_id' => $request->city_id,
                'city' => $request->city,
                'gender' => $request->gender,
                'birth_date' => $request->birth_date,
            ]);

            // Registro del consentimiento. La visibilidad pública es opt-in.
            $user->forceFill([
                'terms_accepted_at' => now(),
                'terms_version' => config('legal.version'),
                'show_on_public_pages' => $user->user_type === 'sugar_baby' && $request->boolean('show_on_public_pages'),
            ])->save();

            if ($request->hasFile('photo')) {
                $paths = $imageService->optimizeAndStore($request->file('photo'), $user->getStoragePath());

                $photo = $user->photos()->create([
                    'photo_path' => $paths['original'],
                    'thumbnail_path' => $paths['thumbnail_path'],
                    'medium_path' => $paths['medium_path'],
                    'large_path' => $paths['large_path'],
                    'file_size' => $paths['file_size'],
                    'order' => 0,
                    'moderation_status' => 'approved',
                    'potential_nudity' => false,
                ]);

                $photo->setAsPrimary();
            }

            $user->profileDetail()->create([
                'is_private' => false,
            ]);

            return $user;
        });

        event(new Registered($user));

        // Notificar a todos los administradores (notificaciones de BD)
        $admins = User::where('role', 'admin')->get();
        if ($admins->isNotEmpty()) {
            Notification::send($admins, new \App\Notifications\AdminNewUserNotification($user));
        }

        // Log the user in so they can access the verification notice page
        Auth::login($user);

        // Redirect to email verification notice instead of dashboard
        return redirect()->route('verification.notice');
    }
}
