@extends('layouts.mobile-app')

@php
    // Perfil lite público: solo foto principal aprobada + datos básicos. Sin contactos, bio ni galería.
    $country = $user->country;
    $placeName = $user->cityModel?->name ?? $user->city ?? $country?->name;
    $pageTitle = $user->name . ($user->age ? ', ' . $user->age : '') . ' – Sugar Baby' . ($placeName ? ' en ' . $placeName : '') . ' | BigDad';
    $metaDescription = 'Conoce a ' . $user->name . ' en BigDad. Inscríbete para ver este perfil completo y conectar con match mutuo.';
    $canonicalUrl = route('profile.public', $user);
    $interests = array_slice($user->profileDetail?->interests ?? [], 0, 2);

    $breadcrumbs = [['BigDad', url('/')], ['Sugar Babies', route('archive.countries')]];
    if ($country) {
        $breadcrumbs[] = ['Sugar Babies en ' . $country->name, route('archive.country', $country->slug)];
    }
    $breadcrumbs[] = [$user->name, null];
@endphp

@section('full_title', $pageTitle)
@section('page-title', $pageTitle)
{{-- No indexar perfiles individuales (privacidad): el SEO lo cargan las páginas de país/ciudad --}}
@section('meta_robots', 'noindex, follow')
@section('meta_description', $metaDescription)
@section('canonical_url', $canonicalUrl)
@section('og_title', $pageTitle)
@section('og_description', $metaDescription)
@section('og_url', $canonicalUrl)
@section('og_image', asset('images/og-image.jpg'))
@section('og_type', 'profile')

@section('content')
    <div class="min-h-screen px-4 sm:px-6 py-10" style="background: var(--theme-gradient-deep);">
        <div class="max-w-md mx-auto">
            <x-breadcrumbs class="mb-6" :items="$breadcrumbs" />

            <div class="glass-card rounded-[2.5rem] overflow-hidden border border-white/10 shadow-2xl">
                {{-- Foto principal --}}
                <div class="relative aspect-[3/4] overflow-hidden">
                    @if ($user->approvedPrimaryPhoto)
                        <img src="{{ $user->approvedPrimaryPhoto->url }}" alt="{{ $user->name }}" width="480" height="640"
                            decoding="async" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-pink-500 to-rose-600">
                            <span class="text-8xl font-black text-white/50">{{ strtoupper(mb_substr($user->name, 0, 1)) }}</span>
                        </div>
                    @endif

                    @if ($user->is_verified)
                        <span class="absolute top-5 left-5 px-3 py-1.5 bg-emerald-500/90 text-white text-[10px] font-black rounded-full uppercase tracking-tighter shadow-lg border border-white/20">
                            ✓ Verificada
                        </span>
                    @endif

                    <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black via-black/40 to-transparent pt-32 pb-8 px-8">
                        <h1 class="text-3xl font-black text-white mb-1 tracking-tight">
                            {{ $user->name }}@if ($user->age), <span class="text-white/80 font-bold">{{ $user->age }}</span>@endif
                        </h1>
                        @if ($placeName)
                            <p class="text-white/70 font-bold text-sm mb-4">📍 {{ $placeName }}</p>
                        @endif
                        @if (count($interests))
                            <div class="flex flex-wrap gap-2">
                                @foreach ($interests as $interest)
                                    <span class="px-3 py-1 bg-white/20 text-white text-[10px] font-black rounded-full border border-white/10 uppercase tracking-tighter">
                                        {{ $interestsOptions[$interest] ?? $interest }}
                                    </span>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Contenido bloqueado (placeholder, sin datos reales) --}}
                <div class="p-6 space-y-4">
                    <div class="grid grid-cols-3 gap-2" aria-hidden="true">
                        @for ($i = 0; $i < 3; $i++)
                            <div class="aspect-square rounded-2xl bg-gradient-to-br from-pink-500/30 to-purple-500/30 blur-[2px] flex items-center justify-center">
                                <span class="text-2xl">🔒</span>
                            </div>
                        @endfor
                    </div>

                    <ul class="text-slate-300 text-sm space-y-2">
                        <li>🔒 Galería de fotos completa</li>
                        <li>🔒 Sobre mí y estilo de vida</li>
                        <li>🔒 Contacto directo (solo Sugar Daddies Premium)</li>
                    </ul>

                    <div class="pt-2 flex flex-col gap-3">
                        <p class="text-white font-bold text-center">Si deseas ver este perfil completo, debes inscribirte.</p>
                        <a href="{{ route('register', ['role' => 'sugar_daddy']) }}" class="theme-btn text-center">
                            Inscríbete para ver este perfil
                        </a>
                        <a href="{{ route('login') }}"
                            class="py-4 rounded-2xl border border-white/20 text-white font-black text-xs uppercase tracking-widest hover:bg-white/10 transition-all text-center">
                            Ya tengo cuenta · Iniciar sesión
                        </a>
                    </div>
                </div>
            </div>

            @if ($country)
                <a href="{{ route('archive.country', $country->slug) }}"
                    class="block mt-6 text-center text-pink-300 font-bold text-sm hover:text-white transition-colors">
                    ← Ver más Sugar Babies en {{ $country->name }}
                </a>
            @endif
        </div>
    </div>
@endsection
