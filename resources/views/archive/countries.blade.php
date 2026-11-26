@extends('layouts.mobile-app')

@php
    $pageTitle = 'Sugar Dating en Latinoamérica: Sugar Babies por País y Ciudad | BigDad';
    $metaDescription = 'Explora Sugar Babies y Sugar Daddies por país y ciudad en Latinoamérica. Perfiles moderados, chat solo con match mutuo y total discreción en BigDad.';
    $canonicalUrl = route('archive.countries');
    $schema = [
        '@context' => 'https://schema.org',
        '@type' => 'CollectionPage',
        'name' => $pageTitle,
        'description' => $metaDescription,
        'url' => $canonicalUrl,
        'inLanguage' => 'es',
    ];
@endphp

@section('full_title', $pageTitle)
@section('page-title', $pageTitle)
@section('meta_robots', 'index, follow')
@section('meta_description', $metaDescription)
@section('canonical_url', $canonicalUrl)
@section('og_title', $pageTitle)
@section('og_description', $metaDescription)
@section('og_url', $canonicalUrl)
@section('og_image', asset('images/og-image.jpg'))
@section('og_type', 'website')

@push('schema_markup')
<script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_PRETTY_PRINT) !!}</script>
@endpush

@section('content')
    <div class="min-h-screen" style="background: var(--theme-gradient-deep);">
        <div class="relative z-0">
            <div class="px-6 py-12 backdrop-blur-xl border-b border-white/10 shadow-2xl relative overflow-hidden"
                style="background: rgba(var(--primary-rgb, 219, 39, 119), 0.2);">
                <div class="absolute -top-24 -right-24 w-64 h-64 bg-pink-500/20 rounded-full blur-3xl"></div>
                <div class="max-w-7xl mx-auto relative z-10 text-center md:text-left">
                    <x-breadcrumbs class="mb-3 flex justify-center md:justify-start" :items="[['BigDad', url('/')], ['Sugar Babies por país', null]]" />
                    <h1 class="text-4xl md:text-6xl font-black text-white uppercase tracking-tighter drop-shadow-2xl leading-tight">
                        Sugar Dating en <span class="text-pink-400 drop-shadow-[0_0_15px_rgba(244,114,182,0.4)]">Latinoamérica</span>
                    </h1>
                    <p class="text-white/80 text-lg mt-4 max-w-3xl">
                        Elige tu país o ciudad y conoce Sugar Babies y Sugar Daddies con perfiles moderados,
                        chat solo con match mutuo y total discreción.
                    </p>
                </div>
            </div>

            <div class="max-w-7xl mx-auto p-6 md:p-10 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach ($countries as $country)
                    <section class="glass-card rounded-3xl p-6 border border-white/10 shadow-2xl">
                        <h2 class="flex items-center gap-3 text-white text-2xl font-black mb-4">
                            @if ($country->iso_code)
                                <img src="https://flagcdn.com/w40/{{ strtolower($country->iso_code) }}.png"
                                    alt="Bandera de {{ $country->name }}" width="32" height="21"
                                    loading="lazy" decoding="async" class="w-8 h-auto rounded-sm">
                            @endif
                            <a href="{{ route('archive.country', $country->slug) }}" class="hover:text-pink-300 transition-colors">
                                Sugar Babies en {{ $country->name }}
                            </a>
                        </h2>
                        @if ($country->hub_cities->isNotEmpty())
                            <ul class="flex flex-wrap gap-2">
                                @foreach ($country->hub_cities->take(8) as $city)
                                    <li>
                                        <a href="{{ route('archive.city', [$country->slug, $city->slug]) }}"
                                            class="inline-block px-3 py-1 rounded-full border border-white/20 bg-white/5 text-white/80 text-sm font-semibold hover:bg-white/10 hover:text-white transition-colors">
                                            {{ $city->name }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </section>
                @endforeach
            </div>
        </div>
    </div>
@endsection
