<span>
    @if ($count > 0)
        <span class="count-badge" aria-hidden="true">{{ $count > 99 ? '99+' : $count }}</span>
    @endif
    <span class="sr-only">{{ trans_choice('robit.cart.count', $count) }}</span>
</span>
