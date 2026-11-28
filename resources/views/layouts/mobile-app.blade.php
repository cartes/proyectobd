<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @hasSection('full_title')
        <title>@yield('full_title')</title>
    @else
        <title>@yield('page-title', 'BigDad') - {{ config('app.name') }}</title>
    @endif
    <meta name="robots" content="@yield('meta_robots', 'noindex, nofollow')">

    {{-- SEO: Description & Canonical --}}
    @hasSection('meta_description')
        <meta name="description" content="@yield('meta_description')">
    @endif
    @hasSection('canonical_url')
        <link rel="canonical" href="@yield('canonical_url')">
    @endif
    @stack('hreflang')

    {{-- Open Graph --}}
    @hasSection('og_title')
        <meta property="og:type" content="@yield('og_type', 'website')">
        <meta property="og:site_name" content="{{ config('app.name') }}">
        <meta property="og:title" content="@yield('og_title')">
        <meta property="og:description" content="@yield('og_description', '')">
        <meta property="og:url" content="@yield('og_url', request()->url())">
        <meta property="og:image" content="@yield('og_image', asset('images/og-image.jpg'))">
        <meta property="og:locale" content="@yield('og_locale', 'es_CL')">
    @endif

    {{-- Twitter Card --}}
    @hasSection('og_title')
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="@yield('og_title')">
        <meta name="twitter:description" content="@yield('og_description', '')">
        <meta name="twitter:image" content="@yield('og_image', asset('images/og-image.jpg'))">
    @endif

    @guest
        @include('partials.analytics')
    @endguest

    {{-- JSON-LD Schema Markup --}}
    @stack('schema_markup')

    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}">

    {{-- Fonts --}}
    @include('partials.fonts')

    {{-- Vite --}}
    @auth
        @vite(['resources/css/app.css', 'resources/js/echo.js', 'resources/js/app.js'])
    @else
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endauth
</head>

@php
    $user = auth()->user();
    $themeClass = 'theme-sb'; // Default theme
    if ($user) {
        $themeClass = $user->user_type === 'sugar_daddy' ? 'theme-sd' : 'theme-sb';
    }
@endphp

<body class="antialiased overflow-x-hidden font-sans {{ $themeClass }}" style="background: var(--theme-bg);">

    {{-- Layout Container --}}
    <div class="flex min-h-screen" x-data="{ menuOpen: false }" @keydown.escape.window="menuOpen = false"
        @resize.window="if (window.innerWidth >= 768) menuOpen = false"
        x-effect="document.body.classList.toggle('overflow-hidden', menuOpen)">

        {{-- SIDEBAR - Tablet y Desktop (≥768px) --}}
        <aside class="side-panel hidden md:flex md:flex-col md:w-64 lg:w-72 fixed inset-y-0 left-0 z-40 shadow-2xl">
            @include('layouts.partials.side-header')
            @include('layouts.partials.side-menu')
        </aside>

        {{-- PANEL DESLIZANTE - Solo Mobile --}}
        <div x-show="menuOpen" x-cloak class="md:hidden fixed inset-0 z-[60]" role="dialog" aria-modal="true"
            aria-label="Menú">
            <div class="absolute inset-0 bg-black/60" @click="menuOpen = false" x-show="menuOpen"
                x-transition.opacity></div>
            <div id="mobile-menu" class="side-panel absolute inset-y-0 left-0 w-[85%] max-w-xs flex flex-col shadow-2xl"
                x-show="menuOpen" x-transition:enter="transition duration-200"
                x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0"
                x-transition:leave="transition duration-150" x-transition:leave-start="translate-x-0"
                x-transition:leave-end="-translate-x-full">
                <button type="button" @click="menuOpen = false" aria-label="Cerrar menú"
                    class="absolute top-4 right-4 w-10 h-10 rounded-xl text-2xl leading-none side-muted">&times;</button>
                @include('layouts.partials.side-header')
                @include('layouts.partials.side-menu')
            </div>
        </div>

        {{-- MAIN CONTENT AREA --}}
        <div class="flex-1 min-w-0 md:ml-64 lg:ml-72">
            <main class="pb-24 md:pb-0 min-h-screen">
                @yield('content')
            </main>

            @include('layouts.partials.bottom-nav')
        </div>
    </div>

    @stack('scripts')
</body>

</html>
