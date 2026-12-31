@props([
    'poster',
    'alt', // Describes the poster, which stands in for the film whenever it cannot play.
    'title',
    'width',
    'height',
    'sources' => [], // url => MIME type, best first. None at all shows the poster.
    'captions' => [], // [['src' => …, 'lang' => 'en', 'label' => 'English'], …]
    'caption' => null,
])

{{-- Nothing but the poster is downloaded until someone presses play. The slot takes the transcript. --}}
@if ($sources === [])
    <x-robit.image :src="$poster" :alt="$alt" :width="$width" :height="$height" :caption="$caption" :attributes="$attributes" />
@else
    <figure {{ $attributes }}>
        <video controls playsinline preload="none" poster="{{ $poster }}" width="{{ $width }}" height="{{ $height }}"
               aria-label="{{ $title }}" data-still-on-error class="h-auto w-full rounded-lg bg-surface">
            @foreach ($sources as $url => $type)
                <source src="{{ $url }}" type="{{ $type }}">
            @endforeach
            @foreach ($captions as $track)
                <track kind="captions" src="{{ $track['src'] }}" srclang="{{ $track['lang'] }}" label="{{ $track['label'] }}" @if ($loop->first) default @endif>
            @endforeach
            <img src="{{ $poster }}" alt="{{ $alt }}" width="{{ $width }}" height="{{ $height }}" loading="lazy" decoding="async" class="h-auto w-full rounded-lg">
        </video>
        @if (filled($caption))
            <figcaption class="mt-3 text-label text-muted">{{ $caption }}</figcaption>
        @endif
        @if (trim($slot) !== '')
            <details class="mt-3 text-label">
                <summary class="inline-flex min-h-11 cursor-pointer items-center underline underline-offset-4">{{ __('robit.media.transcript') }}</summary>
                <div class="prose-measure">{{ $slot }}</div>
            </details>
        @endif
    </figure>
@endif
