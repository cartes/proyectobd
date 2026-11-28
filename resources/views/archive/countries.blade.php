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
    <div class="country-directory">
        <header class="directory-hero">
            <div class="directory-container">
                <x-breadcrumbs :items="[['BigDad', url('/')], ['Sugar Babies por país', null]]" />
                <div class="directory-hero-layout">
                    <div>
                        <p class="directory-eyebrow">Conexiones con intención</p>
                        <h1>Sugar Babies en <span>Latinoamérica.</span></h1>
                        <p class="directory-intro">Una buena conexión puede estar más cerca de lo que imaginas. Elige tu país y descubre perfiles públicos en tu ciudad.</p>
                        <a class="directory-primary" href="#explorar-paises">Explorar países <span aria-hidden="true">↓</span></a>
                    </div>
                    <aside class="directory-note" aria-label="Cómo funciona BigDad">
                        <span class="directory-note-number" aria-hidden="true">01 / 03</span>
                        <h2>Empieza por un lugar.<br>Encuentra una conexión.</h2>
                        <ol>
                            <li><span aria-hidden="true">01</span> Elige tu país o ciudad</li>
                            <li><span aria-hidden="true">02</span> Descubre perfiles públicos</li>
                            <li><span aria-hidden="true">03</span> Conversa cuando haya match mutuo</li>
                        </ol>
                    </aside>
                </div>
                <div class="directory-principles" aria-label="Nuestra comunidad">
                    <span>Solo mayores de 18 años</span>
                    <span>Fotos y textos sujetos a moderación</span>
                    <span>Chat con match mutuo</span>
                </div>
            </div>
        </header>

        <section id="explorar-paises" class="directory-container directory-explore" aria-labelledby="countries-heading"
            x-data="{
                query: '',
                names: {{ Illuminate\Support\Js::from($countries->pluck('name')->values()) }},
                normalize(value) { return value.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase().trim(); },
                matches(name) { return this.normalize(name).includes(this.normalize(this.query)); },
                get count() { return this.names.filter(name => this.matches(name)).length; }
            }">
            <div class="directory-toolbar">
                <div>
                    <p class="directory-eyebrow">Tu próximo encuentro comienza aquí</p>
                    <h2 id="countries-heading">¿Dónde quieres conocer a alguien?</h2>
                    <p class="directory-description">Explora por país o ve directamente a una ciudad.</p>
                </div>
                <div class="directory-search" x-cloak>
                    <label for="country-search">Buscar un país</label>
                    <div>
                        <svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m16 16 5 5"/></svg>
                        <input id="country-search" type="search" x-model="query" placeholder="Por ejemplo, Chile" autocomplete="off" aria-controls="country-results">
                    </div>
                </div>
            </div>
            <p class="directory-result-count" role="status" aria-live="polite" x-cloak x-text="count + (count === 1 ? ' país para explorar' : ' países para explorar')"></p>
            <div id="country-results" class="directory-grid">
                @forelse ($countries as $country)
                    <article class="directory-card" data-search="{{ $country->name }}" x-show="matches($el.dataset.search)">
                        <div class="directory-card-heading">
                            @if ($country->iso_code)
                                <img src="https://flagcdn.com/w80/{{ strtolower($country->iso_code) }}.png"
                                    alt="" width="40" height="28" loading="lazy" decoding="async">
                            @endif
                            <span class="directory-card-label">Explora {{ $country->name }}</span>
                        </div>
                        <h3><a href="{{ route('archive.country', $country->slug) }}">Sugar Babies en <strong>{{ $country->name }}</strong></a></h3>
                        <div class="directory-cities">
                            @if ($country->hub_cities->isNotEmpty())
                                <p>Explora por ciudad</p>
                                <ul>
                                    @foreach ($country->hub_cities->take(8) as $city)
                                        <li><a href="{{ route('archive.city', [$country->slug, $city->slug]) }}">{{ $city->name }}</a></li>
                                    @endforeach
                                </ul>
                            @else
                                <p>Descubre la comunidad de BigDad en {{ $country->name }}.</p>
                            @endif
                        </div>
                        <a class="directory-country-link" href="{{ route('archive.country', $country->slug) }}" aria-label="Explorar Sugar Babies en {{ $country->name }}">Explorar país <span aria-hidden="true">↗</span></a>
                    </article>
                @empty
                    <p class="directory-empty">Pronto podrás explorar nuevos destinos. Vuelve a visitarnos para conocer las novedades.</p>
                @endforelse
            </div>
            @if ($countries->isNotEmpty())
                <div class="directory-empty" x-cloak x-show="count === 0">
                    <h3>No encontramos ese país</h3>
                    <p>Prueba con otro nombre o explora todos los destinos disponibles.</p>
                    <button type="button" @click="query = ''; document.getElementById('country-search').focus()">Ver todos los países</button>
                </div>
            @endif
            @guest
                <aside class="directory-join">
                    <div><p class="directory-eyebrow">Da el siguiente paso</p><h2>El lugar es solo el comienzo.</h2><p>Crea tu cuenta para descubrir perfiles y encontrar conexiones con intereses en común.</p></div>
                    <a class="directory-primary" href="{{ route('register', ['role' => 'sugar_daddy']) }}" rel="nofollow">Crear mi cuenta <span aria-hidden="true">↗</span></a>
                </aside>
            @endguest
        </section>
    </div>
@endsection
