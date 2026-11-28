{{-- CTA de la tarjeta: el invitado debe inscribirse; el usuario logueado ve el perfil --}}
<div class="p-6 bg-black/10 backdrop-blur-xl border-t border-white/5">
    <a href="{{ auth()->check() ? route('profile.show', $profile) : route('register', ['role' => 'sugar_daddy']) }}"
        @guest rel="nofollow" @endguest
        class="block w-full py-4 px-2 text-white font-black rounded-2xl text-xs uppercase tracking-widest transition-all transform hover:scale-[1.02] active:scale-95 shadow-lg border border-white/20 text-center"
        style="background: var(--theme-gradient);">
        {{ auth()->check() ? 'Ver Perfil' : 'Inscríbete para ver este perfil' }}
    </a>
</div>
