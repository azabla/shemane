@guest
    <li><a href="{{ route('login') }}">{{ __('robit.account.sign_in') }}</a></li>
    <li><a href="{{ route('register') }}">{{ __('robit.account.register') }}</a></li>
@else
    <li><a href="{{ route('orders.index') }}">{{ __('robit.account.orders') }}</a></li>
    <li><a href="{{ route('wishlist.index') }}">{{ __('robit.account.wishlist') }}</a></li>
    <li><a href="{{ route('profile.show') }}">{{ __('robit.account.profile') }}</a></li>
    <li>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">{{ __('robit.account.sign_out') }}</button>
        </form>
    </li>
@endguest
