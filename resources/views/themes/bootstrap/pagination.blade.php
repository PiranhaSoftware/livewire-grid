@php
    $lengthAware = $paginator instanceof \Illuminate\Pagination\LengthAwarePaginator;

    $scrollTo ??= null;
    $scrollToAttribute = $scrollTo
        ? "x-on:click=\"(\$el.closest('{$scrollTo}') || document.querySelector('{$scrollTo}')).scrollIntoView()\""
        : '';
@endphp

@if ($paginator->hasPages())
    <nav
        class="d-flex align-items-center sm:justify-content-between"
        role="navigation"
        aria-label="{{ __('Pagination Navigation') }}"
    >

        <div class="{{ $lengthAware ? 'sm:d-none' : '' }} d-flex flex-grow-1 justify-content-between space-x-3">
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

            <div class="d-none sm:d-flex sm:flex-grow-1 sm:align-items-center sm:justify-content-between">
                <div>
                    <p class="fg-2 fs-xs fw-semibold mb-0">
                        {{ __('Showing') }}
                        @if ($paginator->firstItem())
                            <span class="fw-bold">{{ $paginator->firstItem() }}</span>
                            {{ __('to') }}
                            <span class="fw-bold">{{ $paginator->lastItem() }}</span>
                        @else
                            {{ $paginator->count() }}
                        @endif
                        {{ __('of') }}
                        <span class="fw-bold">{{ $paginator->total() }}</span>
                        {{ __('results') }}
                    </p>
                </div>

                <div
                    class="btn-group"
                    role="group"
                >
                    @if (!$paginator->onFirstPage())
                        <button
                            class="btn btn-sm"
                            wire:click="previousPage"
                            {!! $scrollToAttribute !!}
                        >
                            «
                            <span class="visually-hidden">{{ __('Previous Page') }}</span>
                        </button>
                    @endif

                    @foreach ($elements as $element)
                        @if (is_string($element))
                            <span
                                class="btn btn-sm disabled border-0"
                                aria-disabled="true"
                            >
                                {{ $element }}
                            </span>
                        @endif

                        @if (is_array($element))
                            @foreach ($element as $page => $url)
                                @if ($page == $paginator->currentPage())
                                    <span
                                        class="btn active btn-sm border-0"
                                        aria-disabled="true"
                                    >
                                        {{ $page }}
                                    </span>
                                @else
                                    <button
                                        class="btn btn-sm"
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
                            class="btn btn-sm"
                            wire:click="nextPage"
                            {!! $scrollToAttribute !!}
                        >
                            »
                            <span class="visually-hidden">{{ __('Next Page') }}</span>
                        </button>
                    @endif
                </div>
            </div>
        @endif
    </nav>
@endif
