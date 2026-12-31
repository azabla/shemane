@props([
    'src',
    'alt', // Pass "" for a purely decorative picture.
    'width',
    'height',
    'srcset' => null,
    'sizes' => null,
    'sources' => [], // [['srcset' => …, 'type' => 'image/avif', 'media' => …], …], best first.
    'caption' => null,
    'priority' => false, // Only for the largest picture visible on arrival.
])

<figure {{ $attributes }}>
    <picture>
        @foreach ($sources as $source)
            <source srcset="{{ $source['srcset'] }}" @isset($source['type']) type="{{ $source['type'] }}" @endisset @isset($source['media']) media="{{ $source['media'] }}" @endisset @if ($sizes) sizes="{{ $sizes }}" @endif>
        @endforeach
        <img src="{{ $src }}" alt="{{ $alt }}" width="{{ $width }}" height="{{ $height }}"
             @if ($srcset) srcset="{{ $srcset }}" @endif
             @if ($sizes) sizes="{{ $sizes }}" @endif
             @if ($priority) fetchpriority="high" @else loading="lazy" decoding="async" @endif
             class="h-auto w-full rounded-lg bg-surface">
    </picture>
    @if (filled($caption))
        <figcaption class="mt-3 text-label text-muted">{{ $caption }}</figcaption>
    @endif
</figure>
