{{-- Never dismissed on a timer: a failed payment must not vanish while it is being read. --}}
<div class="fixed inset-x-4 bottom-[max(1rem,env(safe-area-inset-bottom))] z-50 sm:left-auto sm:max-w-md" aria-live="polite">
    @foreach (['success', 'error', 'warning'] as $level)
        @if (session($level))
            <div class="alert alert-{{ $level }} mb-0 mt-2 shadow-lg" role="alert">
                <div class="flex items-start gap-2">
                    <x-robit.icon :name="$level" class="mt-2.5" />
                    <p class="min-w-0 grow py-2.5 font-medium break-words">
                        <span class="sr-only">{{ __('robit.flash.'.$level) }}:</span>
                        {{ session($level) }}
                    </p>
                    <button type="button" data-dismiss-flash class="icon-button -mr-2 text-inherit">
                        <x-robit.icon name="close" class="size-5" />
                        <span class="sr-only">{{ __('robit.flash.dismiss') }}</span>
                    </button>
                </div>
            </div>
        @endif
    @endforeach
</div>
