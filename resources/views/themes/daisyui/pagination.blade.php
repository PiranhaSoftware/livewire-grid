@php
    $lengthAware = $paginator instanceof \Illuminate\Pagination\LengthAwarePaginator;

    $scrollTo ??= null;
    $scrollToAttribute = $scrollTo
        ? "x-on:click=\"(\$el.closest('{$scrollTo}') || document.querySelector('{$scrollTo}')).scrollIntoView()\""
        : '';
@endphp

@if ($paginator->hasPages())
    <nav
        class="flex items-center sm:justify-between"
        role="navigation"
        aria-label="{{ __('Pagination Navigation') }}"
    >

        <div class="{{ $lengthAware ? 'sm:hidden' : '' }} flex flex-1 justify-between space-x-2">
            @if (!$paginator->onFirstPage())
                <button
                    class="btn btn-sm"
                    wire:click="previousPage"
                    {!! $scrollToAttribute !!}
                >
                    {{ __('Previous Page') }}
                </button>
            @endif

            @if ($paginator->hasMorePages())
                <button
                    class="btn btn-sm lg:ml-auto"
                    wire:click="nextPage"
                    {!! $scrollToAttribute !!}
                >
                    {{ __('Next Page') }}
                </button>
            @endif
        </div>

        @if ($lengthAware)

            <div class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between">
                <div>
                    <p class="text-base-content/80 text-xs font-semibold">
                        {{ __('Showing') }}
                        @if ($paginator->firstItem())
                            <span class="font-bold">{{ $paginator->firstItem() }}</span>
                            {{ __('to') }}
                            <span class="font-bold">{{ $paginator->lastItem() }}</span>
                        @else
                            {{ $paginator->count() }}
                        @endif
                        {{ __('of') }}
                        <span class="font-bold">{{ $paginator->total() }}</span>
                        {{ __('results') }}
                    </p>
                </div>

                <div class="join rtl:flex-row-reverse">
                    @if (!$paginator->onFirstPage())
                        <button
                            class="btn join-item btn-sm"
                            wire:click="previousPage"
                            {!! $scrollToAttribute !!}
                        >
                            «
                            <span class="sr-only">{{ __('Previous Page') }}</span>
                        </button>
                    @endif

                    @foreach ($elements as $element)
                        @if (is_string($element))
                            <span
                                class="btn join-item btn-sm"
                                aria-disabled="true"
                            >
                                {{ $element }}
                            </span>
                        @endif

                        @if (is_array($element))
                            @foreach ($element as $page => $url)
                                @if ($page == $paginator->currentPage())
                                    <span
                                        class="btn join-item btn-active btn-sm"
                                        aria-disabled="true"
                                    >
                                        {{ $page }}
                                    </span>
                                @else
                                    <button
                                        class="btn join-item btn-sm"
                                        wire:click="gotoPage({{ $page }})"
                                        {!! $scrollToAttribute !!}
                                    >
                                        {{ $page }}
                                    </button>
                                @endif
                            @endforeach
                        @endif
                    @endforeach

                    @if ($paginator->hasMorePages())
                        <button
                            class="btn join-item btn-sm"
                            wire:click="nextPage"
                            {!! $scrollToAttribute !!}
                        >
                            »
                            <span class="sr-only">{{ __('Next Page') }}</span>
                        </button>
                    @endif
                </div>
            </div>
        @endif
    </nav>
@endif
