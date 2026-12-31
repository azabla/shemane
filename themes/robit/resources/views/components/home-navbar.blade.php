<header class="bg-cotton">
    <div class="page-container flex items-center gap-1 py-2 lg:grid lg:grid-cols-[1fr_auto_1fr] lg:gap-8 lg:pt-5 lg:pb-3">
        <a href="#site-nav" data-menu-open aria-controls="site-menu" class="icon-button -ml-2 lg:hidden">
            <x-robit.icon name="menu" />
            <span class="sr-only">{{ __('robit.menu.open') }}</span>
        </a>

        <x-robit.search-form id="header-search" class="hidden max-w-72 lg:block" />

        <a href="{{ route('home') }}" aria-label="{{ __('robit.home', ['store' => $storeName]) }}" class="flex min-h-11 min-w-0 grow items-center px-1 lg:justify-center">
            @if ($logo = $currentStore?->logoUrl())
                <img src="{{ $logo }}" alt="" class="h-10 w-auto max-w-48 object-contain lg:h-14 lg:max-w-64">
            @else
                <span class="wordmark">{{ $storeName }}</span>
            @endif
        </a>

        <div class="flex items-center lg:justify-end">
            <a href="{{ route('products.index') }}#keyword" class="icon-button lg:hidden">
                <x-robit.icon name="search" />
                <span class="sr-only">{{ __('robit.search.label') }}</span>
            </a>

            <details data-account-menu class="relative hidden sm:block">
                <summary class="icon-button cursor-pointer list-none [&::-webkit-details-marker]:hidden">
                    <x-robit.icon name="account" />
                    <span class="sr-only">{{ __('robit.menu.account') }}</span>
                </summary>
                <ul class="nav-stack absolute right-0 z-40 mt-1 w-56 rounded-lg border border-hairline bg-white p-2 shadow-lg">
                    <x-robit.account-links />
                </ul>
            </details>

            <a href="{{ route('cart.index') }}" class="icon-button -mr-2">
                <x-robit.icon name="cart" />
                <span class="sr-only">{{ __('robit.cart.label') }}:</span>
                <livewire:cart-count />
            </a>
        </div>
    </div>

    <nav aria-label="{{ __('robit.menu.main') }}" class="page-container hidden pb-2 lg:block">
        <x-filament-menu-builder::menu slug="main" view="components.menus.main" class="nav-row" />
    </nav>

    <div class="selvedge" aria-hidden="true"></div>

    <dialog id="site-menu" aria-label="{{ __('robit.menu.open') }}" class="drawer">
        <div class="flex min-h-full flex-col gap-6 px-4 pt-3 pb-[max(1.5rem,env(safe-area-inset-bottom))]">
            <form method="dialog" class="flex items-center justify-between gap-4">
                <span class="wordmark">{{ $storeName }}</span>
                <button class="icon-button -mr-2">
                    <x-robit.icon name="close" />
                    <span class="sr-only">{{ __('robit.menu.close') }}</span>
                </button>
            </form>

            <x-robit.search-form id="menu-search" />

            <nav aria-label="{{ __('robit.menu.main') }}">
                <x-filament-menu-builder::menu slug="main" view="components.menus.main" class="nav-stack text-lead" />
            </nav>

            <nav aria-label="{{ __('robit.menu.account') }}" class="mt-auto border-t border-hairline pt-4">
                <ul class="nav-stack">
                    <x-robit.account-links />
                </ul>
            </nav>
        </div>
    </dialog>
</header>
