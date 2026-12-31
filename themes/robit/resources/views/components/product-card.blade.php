@props(['product'])

@php
    $card = app(\App\View\Storefront\ProductPresenter::class)->card($product);
    $isOut = $card['stock_state'] === 'out';
    $isLow = $card['stock_state'] === 'low';
@endphp

<article class="group flex flex-col">
    <a href="{{ $card['url'] }}" class="flex flex-col rounded-lg">
        <span class="relative block aspect-4/5 overflow-hidden rounded-lg bg-surface">
            <img src="{{ $card['image'] }}" alt="" loading="lazy" decoding="async" class="size-full object-cover">
            @if ($isOut || $isLow)
                <span class="product-badge">{{ __('robit.product.'.$card['stock_state']) }}</span>
            @endif
        </span>

        <h3 class="mt-4 font-display text-lead leading-snug text-ink underline-offset-4 group-hover:underline">{{ $card['name'] }}</h3>
    </a>

    @if ($card['summary'])
        <p class="mt-1 line-clamp-2 text-label text-muted">{{ $card['summary'] }}</p>
    @endif

    @if ($card['review_count'] > 0)
        <p class="mt-2 text-label text-muted">
            <span aria-hidden="true">&#9733; {{ number_format($card['rating'], 1) }} ({{ $card['review_count'] }})</span>
            <span class="sr-only">{{ trans_choice('robit.product.rating', $card['review_count'], ['rating' => number_format($card['rating'], 1)]) }}</span>
        </p>
    @endif

    <div class="mt-auto flex flex-wrap items-end justify-between gap-3 pt-4">
        <p class="data font-medium text-ink">
            @if ($card['from_price'])<span class="font-normal text-muted">{{ __('robit.product.from') }}</span>@endif
            {{ $card['price'] }}
            @if ($card['was_price'])
                <s class="ml-1 text-label font-normal text-muted"><span class="sr-only">{{ __('robit.product.was') }} </span>{{ $card['was_price'] }}</s>
            @endif
            <span @class(['block text-caption font-normal', 'text-warning-700' => $isLow, 'text-muted' => ! $isLow])>
                {{ $isLow ? __('robit.product.left', ['count' => $card['stock']]) : __('robit.product.'.$card['stock_state']) }}
            </span>
        </p>

        @if ($card['requires_choice'] && ! $isOut)
            <a href="{{ $card['url'] }}" class="btn btn-secondary btn-sm">{{ __('robit.product.choose') }}<span class="sr-only">: {{ $card['name'] }}</span></a>
        @else
            <form action="{{ $card['add_url'] }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-secondary btn-sm" @disabled($isOut)>{{ __($isOut ? 'robit.product.sold_out' : 'robit.product.add') }}<span class="sr-only">: {{ $card['name'] }}</span></button>
            </form>
        @endif
    </div>
</article>
