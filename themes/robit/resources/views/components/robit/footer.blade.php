<footer class="mt-20 bg-primary-800 text-ink-inverse">
    <div class="selvedge bg-linen" aria-hidden="true"></div>

    <div class="page-container grid gap-10 py-12 md:grid-cols-2 lg:grid-cols-4 lg:py-16">
        <div>
            <p class="wordmark text-white">{{ $storeName }}</p>
            @if (filled($currentStore?->tagline))
                <p class="mt-3 max-w-xs">{{ $currentStore->tagline }}</p>
            @endif
            @if ($currentStore && $currentStore->addressLines() !== [])
                <address class="mt-4 text-label not-italic">{!! collect($currentStore->addressLines())->map(fn ($line) => e($line))->implode('<br>') !!}</address>
            @endif
        </div>

        <nav id="site-nav" tabindex="-1" aria-labelledby="footer-shop">
            <h2 id="footer-shop" class="mb-2 font-medium text-white">{{ __('robit.footer.shop') }}</h2>
            <x-filament-menu-builder::menu slug="main" view="components.menus.main" class="footer-links" />
        </nav>

        <nav aria-labelledby="footer-help">
            <h2 id="footer-help" class="mb-2 font-medium text-white">{{ __('robit.footer.help') }}</h2>
            <ul class="footer-links">
                <li><a href="{{ route('contact') }}">{{ __('robit.footer.contact') }}</a></li>
                {{-- Policy pages: add them to a menu with the slug "footer" once they are written. --}}
                <x-filament-menu-builder::menu slug="footer" view="components.menus.footer" />
                <li><a href="{{ route('orders.index') }}">{{ __('robit.account.orders') }}</a></li>
                @guest
                    <li><a href="{{ route('login') }}">{{ __('robit.account.sign_in') }}</a></li>
                @endguest
            </ul>
        </nav>

        @if (filled($currentStore?->email) || filled($currentStore?->phone) || filled($currentStore?->socialLinks()))
            <div>
                <h2 class="mb-2 font-medium text-white">{{ __('robit.footer.reach') }}</h2>
                <ul class="footer-links">
                    @if (filled($currentStore->email))
                        <li><a href="mailto:{{ $currentStore->email }}" class="break-all">{{ $currentStore->email }}</a></li>
                    @endif
                    @if (filled($currentStore->phone))
                        <li><a href="tel:{{ preg_replace('/[^\d+]/', '', $currentStore->phone) }}">{{ $currentStore->phone }}</a></li>
                    @endif
                    @foreach ($currentStore->socialLinks() as $network => $url)
                        <li><a href="{{ $url }}" rel="noopener">{{ $network }}</a></li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    <div class="page-container">
        <p class="border-t border-primary-600 py-5 text-label text-muted-inverse">{{ $currentStore?->footer_text ?: '© '.date('Y').' '.$storeName }}</p>
    </div>
</footer>
