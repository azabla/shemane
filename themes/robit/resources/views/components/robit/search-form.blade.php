@props(['id'])

<form action="{{ route('products.index') }}" method="GET" role="search" {{ $attributes->class('relative') }}>
    <label for="{{ $id }}" class="sr-only">{{ __('robit.search.label') }}</label>
    <input id="{{ $id }}" type="search" name="keyword" value="{{ request()->string('keyword') }}"
           placeholder="{{ __('robit.search.label') }}" autocomplete="off" class="form-input min-h-11 pr-12">
    <button type="submit" class="icon-button absolute top-0 right-0">
        <x-robit.icon name="search" class="size-5" />
        <span class="sr-only">{{ __('robit.search.submit') }}</span>
    </button>
</form>
