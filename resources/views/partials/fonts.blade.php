{{-- Fuentes únicas del sitio (Bunny Fonts, GDPR-friendly): solo los pesos usados, display=swap, carga no bloqueante. --}}
@php
    $fontsUrl = 'https://fonts.bunny.net/css?family=figtree:300,400,500,600,700,800,900|montserrat:400,600,700,800&display=swap';
@endphp
<link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
<link rel="preload" as="style" href="{{ $fontsUrl }}">
<link rel="stylesheet" media="print" onload="this.media='all'" href="{{ $fontsUrl }}">
<noscript><link rel="stylesheet" href="{{ $fontsUrl }}"></noscript>
