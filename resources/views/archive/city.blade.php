@extends('layouts.mobile-app')

@php
    $pageTitle = 'Sugar Babies en ' . $city->name . ', ' . $country->name . ' | BigDad'
        . ($users->currentPage() > 1 ? ' – Página ' . $users->currentPage() : '');
    $metaDescription = 'Sugar Babies en ' . $city->name . ', ' . $country->name . ': perfiles moderados, chat solo con match mutuo y total discreción en BigDad. ¡Únete gratis!';
    $canonicalUrl = route('archive.city', [$country->slug, $city->slug]) . ($users->currentPage() > 1 ? '?page=' . $users->currentPage() : '');
    $ogImage = $users->isNotEmpty() && $users->first()->primaryPhoto ? $users->first()->primaryPhoto->url : asset('images/og-image.jpg');
@endphp

@section('full_title', $pageTitle)
@section('page-title', $pageTitle)
@section('meta_robots', $users->total() < 3 ? 'noindex, follow' : 'index, follow')
@section('meta_description', $metaDescription)
@section('canonical_url', $canonicalUrl)

@push('hreflang')
    @if ($country->iso_code)
        <link rel="alternate" hreflang="es-{{ strtoupper($country->iso_code) }}" href="{{ $canonicalUrl }}">
    @endif
@endpush
@section('og_title', $pageTitle)
@section('og_description', $metaDescription)
@section('og_url', $canonicalUrl)
@section('og_image', $ogImage)
@section('og_type', 'website')

@push('schema_markup')
<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@@graph": [
        {
            "@@type": "CollectionPage",
            "name": "{{ $pageTitle }}",
            "description": "{{ $metaDescription }}",
            "url": "{{ route('archive.city', [$country->slug, $city->slug]) }}",
            "inLanguage": "es",
            "numberOfItems": {{ $users->total() }},
            "mainEntity": {
                "@@type": "ItemList",
                "name": "Sugar Babies en {{ $city->name }}",
                "numberOfItems": {{ $users->total() }},
                "itemListElement": [
                    @foreach ($users as $index => $profile)
                    {
                        "@@type": "ListItem",
                        "position": {{ (($users->currentPage() - 1) * $users->perPage()) + $loop->index + 1 }},
                        "url": "{{ url('/profile/' . $profile->id) }}",
                        "name": "{{ $profile->name }}, {{ $profile->age }} años – {{ $city->name }}"
                    }{{ !$loop->last ? ',' : '' }}
                    @endforeach
                ]
            }
        }
    ]
}
</script>
@endpush

@section('content')
    <div class="min-h-screen" style="background: var(--theme-gradient-deep);">
        <div class="relative z-0">
            {{-- Header del Archivo --}}
            <div class="px-6 py-12 backdrop-blur-xl border-b border-white/10 shadow-2xl relative overflow-hidden"
                style="background: rgba(var(--primary-rgb, 219, 39, 119), 0.2);">

                <div class="absolute -top-24 -right-24 w-64 h-64 bg-pink-500/20 rounded-full blur-3xl"></div>
                <div class="absolute top-1/2 -left-12 w-48 h-48 bg-fuchsia-500/10 rounded-full blur-2xl"></div>

                <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-center md:items-start gap-8 relative z-10">
                    {{-- Bandera con icono de ciudad --}}
                    <div class="relative">
                        <div
                            class="w-32 h-32 md:w-40 md:h-40 rounded-full overflow-hidden border-4 border-white/30 shadow-2xl ring-8 ring-white/10 animate-float flex items-center justify-center"
                            style="background: rgba(var(--primary-rgb, 219, 39, 119), 0.3);">
                            <img src="https://flagcdn.com/w160/{{ strtolower($country->iso_code) }}.png"
                                alt="{{ $country->name }}" width="160" height="107" decoding="async"
                                class="w-full h-full object-cover opacity-60">
                            <div class="absolute inset-0 flex items-center justify-center text-5xl">🏙️</div>
                        </div>
                        <div class="absolute -bottom-2 -right-2 bg-white rounded-full p-2 shadow-lg border border-pink-100">
                            <span class="text-2xl">✨</span>
                        </div>
                    </div>

                    <div class="text-center md:text-left">
                        <x-breadcrumbs class="mb-3 flex justify-center md:justify-start" :items="[['BigDad', url('/')], ['Sugar Babies', route('archive.countries')], [$country->name, route('archive.country', $country->slug)], [$city->name, null]]" />
                        <h1
                            class="text-4xl md:text-6xl font-black text-white uppercase tracking-tighter drop-shadow-2xl leading-tight">
                            Sugar Babies <br>
                            <span
                                class="text-pink-400 drop-shadow-[0_0_15px_rgba(244,114,182,0.4)]">{{ $city->name }}</span>
                        </h1>
                        <p class="text-white/60 text-sm font-bold mt-2 uppercase tracking-widest">{{ $country->name }}</p>
                        <p
                            class="text-white/80 text-lg font-black mt-4 uppercase tracking-[0.2em] flex items-center justify-center md:justify-start gap-3">
                            <span class="w-8 h-[2px] bg-pink-500"></span>
                            {{ $users->total() }} Perfiles Públicos
                            <span class="w-8 h-[2px] bg-pink-500"></span>
                        </p>
                    </div>
                </div>
            </div>

            {{-- Grid de Cards --}}
            @if ($users->count() > 0)
                <div
                    class="p-6 md:p-10 max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-10">
                    @foreach ($users as $profile)
                        <div
                            class="glass-card rounded-[2.5rem] overflow-hidden group hover:scale-[1.02] transition-all duration-500 relative flex flex-col border border-white/10 shadow-2xl">

                            {{-- Foto Principal --}}
                            <div class="relative aspect-[3/4] overflow-hidden">
                                @if ($profile->primaryPhoto)
                                    <img src="{{ $profile->primaryPhoto->url }}" alt="{{ $profile->name }}"
                                        width="480" height="640" decoding="async"
                                        loading="{{ $loop->index < 4 ? 'eager' : 'lazy' }}"
                                        class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                                @else
                                    <div
                                        class="w-full h-full flex items-center justify-center bg-gradient-to-br from-pink-500 to-rose-600">
                                        <span
                                            class="text-8xl font-black text-white/50 drop-shadow-2xl">{{ strtoupper(substr($profile->name, 0, 1)) }}</span>
                                    </div>
                                @endif

                                {{-- Badges --}}
                                <div class="absolute top-5 left-5 right-5 flex justify-between items-start">
                                    @if ($profile->is_verified)
                                        <span
                                            class="px-3 py-1.5 bg-emerald-500/90 backdrop-blur-md text-white text-[10px] font-black rounded-full uppercase tracking-tighter shadow-lg flex items-center gap-1.5 border border-white/20">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                                    d="M9 12l2 2 4-4m5.618-4.016A3.33 3.33 0 0018.333 2.667h-2.14a3.33 3.33 0 01-2.14-1.18l-1.04-1.04a1.66 1.66 0 00-2.347 0L9.61 1.487a3.33 3.33 0 01-2.14 1.18H5.333a3.33 3.33 0 00-3.333 3.333v2.14a3.33 3.33 0 01-1.18 2.14l-1.04 1.04a1.66 1.66 0 000 2.347l1.04 1.04a3.33 3.33 0 011.18 2.14v2.14A3.33 3.33 0 005.333 21.333h2.14a3.33 3.33 0 012.14 1.18l1.04 1.04a1.66 1.66 0 002.347 0l1.04-1.04a3.33 3.33 0 012.14-1.18h2.14a3.33 3.33 0 003.333-3.333v-2.14a3.33 3.33 0 011.18-2.14l1.04-1.04a1.66 1.66 0 000-2.347l-1.04-1.04a3.33 3.33 0 01-1.18-2.14v-2.14z" />
                                            </svg>
                                            Verificada
                                        </span>
                                    @endif

                                    <div
                                        class="w-10 h-10 bg-white/10 backdrop-blur-md rounded-full flex items-center justify-center border border-white/20">
                                        <img src="https://flagcdn.com/w40/{{ strtolower($country->iso_code) }}.png"
                                            width="24" height="24" loading="lazy" decoding="async"
                                            alt="{{ $country->name }}" class="w-6 h-6 rounded-full object-cover">
                                    </div>
                                </div>

                                {{-- Info Overlay --}}
                                <div
                                    class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black via-black/40 to-transparent pt-32 pb-8 px-8">
                                    <h2 class="text-3xl font-black text-white mb-1 tracking-tight">
                                        {{ $profile->name }}, <span
                                            class="text-white/80 font-bold">{{ $profile->age }}</span>
                                    </h2>
                                    <p class="text-white/70 flex items-center gap-2 mb-4 font-bold text-sm">
                                        <svg class="w-4 h-4 text-emerald-400" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z"
                                                clip-rule="evenodd" />
                                        </svg>
                                        {{ $city->name }}
                                    </p>

                                    @if ($profile->profileDetail && $profile->profileDetail->interests)
                                        <div class="flex flex-wrap gap-2">
                                            @foreach (array_slice($profile->profileDetail->interests, 0, 2) as $interest)
                                                <span
                                                    class="px-3 py-1 bg-white/20 backdrop-blur-md text-white text-[10px] font-black rounded-full border border-white/10 uppercase tracking-tighter shadow-sm">
                                                    {{ $interestsOptions[$interest] ?? $interest }}
                                                </span>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            </div>

                            {{-- Botón CTA --}}
                            <div class="p-6 bg-black/10 backdrop-blur-xl border-t border-white/5">
                                <a href="{{ url('/profile/' . $profile->id) }}"
                                    class="block w-full py-4 text-white font-black rounded-2xl text-xs uppercase tracking-widest transition-all transform hover:scale-[1.02] active:scale-95 shadow-lg border border-white/20 text-center"
                                    style="background: var(--theme-gradient);">
                                    Ver Perfil Completo
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Paginación --}}
                @if ($users->hasMorePages())
                    <div class="pb-20 flex justify-center">
                        <a href="{{ $users->nextPageUrl() }}" class="theme-btn px-12 py-5">
                            Ver más Sugar Babies
                        </a>
                    </div>
                @endif
            @else
                {{-- Empty State --}}
                <div class="min-h-[60vh] flex items-center justify-center p-8">
                    <div class="glass-card rounded-[3rem] p-16 max-w-lg text-center border border-white/10 shadow-2xl">
                        <div class="w-24 h-24 bg-white/5 rounded-full flex items-center justify-center mx-auto mb-8">
                            <svg class="w-12 h-12 text-white/20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <h3 class="text-3xl font-black text-white uppercase tracking-tighter mb-4">Próximamente</h3>
                        <p class="text-white/60 font-bold mb-10 leading-relaxed">Aún no tenemos Sugar Babies públicas
                            registradas en {{ $city->name }}. ¡Sé la primera en unirte!</p>
                        <div class="flex flex-col gap-3 items-center">
                            <a href="{{ route('register') }}" class="theme-btn px-10">Crear mi Perfil</a>
                            <a href="{{ route('archive.country', $country->slug) }}"
                               class="text-white/50 text-sm hover:text-white/80 transition-colors font-bold">
                                ← Ver todas en {{ $country->name }}
                            </a>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Otras ciudades del mismo país (enlazado interno) --}}
            @if ($otherCities->isNotEmpty())
                <nav aria-label="Otras ciudades en {{ $country->name }}" class="max-w-7xl mx-auto px-6 md:px-10 pb-16">
                    <h2 class="text-white text-xl md:text-2xl font-black uppercase tracking-tight mb-4">Otras ciudades en {{ $country->name }}</h2>
                    <ul class="flex flex-wrap gap-3">
                        @foreach ($otherCities as $other)
                            <li>
                                <a href="{{ route('archive.city', [$country->slug, $other->slug]) }}"
                                    class="inline-block px-5 py-2 rounded-full border border-white/20 bg-white/5 text-white/80 text-sm font-bold hover:bg-white/10 hover:text-white transition-colors">
                                    Sugar Babies en {{ $other->name }}
                                </a>
                            </li>
                        @endforeach
                        <li>
                            <a href="{{ route('archive.country', $country->slug) }}"
                                class="inline-block px-5 py-2 rounded-full border border-pink-500/40 bg-pink-500/10 text-pink-300 text-sm font-bold hover:bg-pink-500/20 transition-colors">
                                Todo {{ $country->name }}
                            </a>
                        </li>
                    </ul>
                </nav>
            @endif
        </div>
    </div>
@endsection
