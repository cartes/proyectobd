{{-- Menú único: lo usan el sidebar (≥768px) y el panel deslizante móvil --}}
@php
    $user = auth()->user();
    if ($user) {
        $isDaddy = $user->user_type === 'sugar_daddy';
        $links = [
            ['Descubrir ' . ($isDaddy ? 'Babies' : 'Daddies'), route('discover.index'), request()->routeIs('discover.index'), 'sparkles'],
            ['Favoritos', route('discover.favorites'), request()->routeIs('discover.favorites'), 'heart'],
            ['Matches', route('matches.index'), request()->routeIs('matches.*'), 'star'],
            ['Mensajes', route('chat.index'), request()->routeIs('chat.*'), 'chat'],
            ['Dashboard', route('dashboard'), request()->routeIs('dashboard'), 'home'],
            ['Mi Perfil', route('profile.show'), request()->routeIs('profile.*'), 'user'],
        ];
    } else {
        $links = [
            ['Inicio', route('welcome'), request()->routeIs('welcome'), 'home'],
            ['Sugar Babies por país', route('archive.countries'), request()->routeIs('archive.*', 'profile.public'), 'globe'],
            ['Planes Premium', route('plans.public'), request()->routeIs('plans.public'), 'gem'],
            ['Blog de Noticias', route('blog.index'), request()->routeIs('blog.*'), 'news'],
            ['Registrarse', route('register'), false, 'user-plus'],
        ];
    }
@endphp

<nav aria-label="Menú principal" class="flex-1 min-h-0 overflow-y-auto px-4 py-2 space-y-1">
    @foreach ($links as [$label, $url, $active, $icon])
        <a href="{{ $url }}" class="side-link {{ $active ? 'side-link-active' : '' }}"
            @if ($active) aria-current="page" @endif>
            @include('layouts.partials.menu-icon', ['icon' => $icon])
            <span>{{ $label }}</span>
        </a>
    @endforeach
</nav>

<div class="p-4 border-t side-divider">
    @if ($user)
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="side-link w-full !text-red-500">
                @include('layouts.partials.menu-icon', ['icon' => 'logout'])
                <span>Salir</span>
            </button>
        </form>
    @else
        <a href="{{ route('login') }}" class="theme-btn block text-center">Iniciar Sesión</a>
    @endif
    <p class="mt-3 flex justify-center gap-4 text-xs side-muted">
        <a href="{{ route('legal.terms') }}" class="hover:underline">Términos</a>
        <a href="{{ route('legal.privacy') }}" class="hover:underline">Privacidad</a>
    </p>
</div>
