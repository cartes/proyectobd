@props(['items' => [], 'tone' => 'dark'])
@php
    // $items: [[label, url|null], ...]. El último elemento es la página actual (sin enlace).
    $items = array_values($items);
    $last = count($items) - 1;
    $ld = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => collect($items)->map(fn ($item, $i) => array_filter([
            '@type' => 'ListItem',
            'position' => $i + 1,
            'name' => $item[0],
            'item' => $item[1] ?? null,
        ]))->all(),
    ];
    $linkClass = $tone === 'light' ? 'text-gray-500 hover:text-amber-600' : 'text-white/60 hover:text-white';
    $currentClass = $tone === 'light' ? 'text-gray-900' : 'text-pink-400';
    $sepClass = $tone === 'light' ? 'text-gray-400' : 'text-white/30';
@endphp
<nav aria-label="Migas de pan" {{ $attributes->merge(['class' => 'text-xs sm:text-sm']) }}>
    <ol class="flex flex-wrap items-center gap-x-2 gap-y-1">
        @foreach ($items as $i => $item)
            <li class="flex items-center gap-2">
                @if ($i < $last && ! empty($item[1]))
                    <a href="{{ $item[1] }}" class="{{ $linkClass }} transition-colors">{{ $item[0] }}</a>
                    <span class="{{ $sepClass }}" aria-hidden="true">›</span>
                @else
                    <span class="{{ $currentClass }} font-semibold" aria-current="page">{{ $item[0] }}</span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
<script type="application/ld+json">{!! json_encode($ld, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_PRETTY_PRINT) !!}</script>
