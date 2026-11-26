{{-- Google Analytics 4 (único punto de carga). Acepta $gaId opcional para sobreescribir el ID por defecto. --}}
@php
    $measurementId = !empty($gaId) ? $gaId : config('services.google_analytics.id');
@endphp
@if ($measurementId)
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ $measurementId }}"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        // Excluye las visitas del propietario: abrir /?no_track=1 una vez por navegador (/?no_track=0 lo revierte).
        try {
            const q = new URLSearchParams(location.search).get('no_track');
            if (q === '1') localStorage.setItem('no_track', '1');
            if (q === '0') localStorage.removeItem('no_track');
        } catch (e) {}
        if (!(function() { try { return localStorage.getItem('no_track') === '1'; } catch (e) { return false; } })()) {
            gtag('js', new Date());
            gtag('config', @json($measurementId));
        }
    </script>
@endif
