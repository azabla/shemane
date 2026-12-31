{{-- The "main" menu, edited in the admin. Until it has items the shop is still reachable. --}}
<ul {{ $attributes }}>
    @if (blank($menuItems))
        <li><a href="{{ route('products.index') }}" @if (request()->routeIs('products.index')) aria-current="page" @endif>{{ __('robit.nav.shop') }}</a></li>
    @else
        <x-robit.menu-items :items="$menuItems" />
    @endif
</ul>
