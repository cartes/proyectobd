{{-- Barra inferior - Solo Mobile (<768px). El resto de opciones vive en el panel "Menú". --}}
@php
    $user = auth()->user();
    if ($user) {
        $left = [
            [$user->user_type === 'sugar_daddy' ? 'Babies' : 'Daddies', route('discover.index'), request()->routeIs('discover.index'), 'sparkles'],
            ['Matches', route('matches.index'), request()->routeIs('matches.*'), 'star'],
        ];
        $center = ['Dashboard', route('dashboard'), request()->routeIs('dashboard')];
        $right = [['Chat', route('chat.index'), request()->routeIs('chat.*'), 'chat']];
    } else {
        $left = [
            ['Países', route('archive.countries'), request()->routeIs('archive.*', 'profile.public'), 'globe'],
            ['Planes', route('plans.public'), request()->routeIs('plans.public'), 'gem'],
        ];
        $center = ['Inicio', route('welcome'), request()->routeIs('welcome')];
        $right = [['Unirse', route('register'), false, 'user-plus']];
    }
@endphp
<nav aria-label="Navegación inferior" class="side-panel md:hidden fixed bottom-0 inset-x-0 z-50 border-t side-divider shadow-[0_-8px_30px_rgba(0,0,0,0.25)]"
    style="padding-bottom: env(safe-area-inset-bottom);">
    <div class="grid grid-cols-5 items-center h-20 px-1">
        @foreach ($left as [$label, $url, $active, $icon])
            <a href="{{ $url }}" class="bottom-link {{ $active ? 'bottom-link-active' : '' }}">
                @include('layouts.partials.menu-icon', ['icon' => $icon, 'class' => 'w-6 h-6'])
                <span>{{ $label }}</span>
            </a>
        @endforeach

        <a href="{{ $center[1] }}" aria-label="{{ $center[0] }}" class="justify-self-center -mt-8">
            <span class="w-16 h-16 rounded-full flex items-center justify-center text-white shadow-xl border-4 border-white/20"
                style="background: var(--theme-gradient);">
                @include('layouts.partials.menu-icon', ['icon' => 'home', 'class' => 'w-7 h-7'])
            </span>
        </a>

        @foreach ($right as [$label, $url, $active, $icon])
            <a href="{{ $url }}" class="bottom-link {{ $active ? 'bottom-link-active' : '' }}">
                @include('layouts.partials.menu-icon', ['icon' => $icon, 'class' => 'w-6 h-6'])
                <span>{{ $label }}</span>
            </a>
        @endforeach

        <button type="button" @click="menuOpen = true" :aria-expanded="menuOpen" aria-controls="mobile-menu"
            class="bottom-link">
            @include('layouts.partials.menu-icon', ['icon' => 'menu', 'class' => 'w-6 h-6'])
            <span>Menú</span>
        </button>
    </div>
</nav>
