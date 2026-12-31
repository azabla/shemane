@props(['name'])

@php
    $paths = [
        'menu' => 'M4 7h16M4 12h16M4 17h16',
        'close' => 'M6 6l12 12M18 6L6 18',
        'search' => 'M11 18a7 7 0 100-14 7 7 0 000 14zM20 20l-4-4',
        'account' => 'M12 12a4 4 0 100-8 4 4 0 000 8zM5 20c.6-3.4 3.4-5 7-5s6.4 1.6 7 5',
        'cart' => 'M6 8h12l1 12H5L6 8zM9 8V7a3 3 0 016 0v1',
        'success' => 'M12 21a9 9 0 100-18 9 9 0 000 18zM8.5 12.5l2.5 2.5 4.5-5',
        'error' => 'M12 21a9 9 0 100-18 9 9 0 000 18zM9 9l6 6M15 9l-6 6',
        'warning' => 'M12 4l9 16H3l9-16zM12 10v4M12 17v.01',
    ];
@endphp

<svg {{ $attributes->class('size-6 shrink-0') }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
    <path d="{{ $paths[$name] }}" />
</svg>
