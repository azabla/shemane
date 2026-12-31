@props(['items'])

@foreach ($items as $item)
    @php
        $path = trim(parse_url($item->link, PHP_URL_PATH) ?? '', '/');
        $current = $item->route
            ? request()->routeIs($item->route)
            : ($path === '' ? request()->path() === '/' : request()->is($path));
    @endphp
    <li class="{{ $item->wrapper_class }}">
        <a href="{{ $item->link }}" class="{{ $item->link_class }}"
           @if ($item->target === '_blank') target="_blank" rel="noopener" @endif
           @if ($current) aria-current="page" @endif>{{ $item->name }}</a>
    </li>
@endforeach
