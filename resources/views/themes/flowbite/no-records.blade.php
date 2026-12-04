<p
    role="alert"
    @class([
        'pg-no-records',
        $renderThemeClass(
            'no-records',
            'text-heading rounded-base bg-neutral-secondary-medium mt-4 flex items-start p-4 text-sm sm:items-center'),
    ])
>
    <svg
        class="me-2 mt-0.5 size-4 shrink-0 sm:mt-0"
        aria-hidden="true"
        xmlns="http://www.w3.org/2000/svg"
        width="24"
        height="24"
        fill="none"
        viewBox="0 0 24 24"
    >
        <path
            stroke="currentColor"
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M10 11h2v5m-2 0h4m-2.592-8.5h.01M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"
        />
    </svg>

    @php
        $isFilterd = ($hasConcern('filtering') || $hasConcern('advanced-filtering')) && $hasActiveFilters;
        $isSearched = $hasConcern('search') && $hasActiveSearch;
    @endphp

    @if ($isFilterd || $isSearched)
        {{ $noResultsMessage }}
        <span class="mt-2 inline-flex w-full space-x-4 md:ml-auto md:mt-0 md:w-auto">
            @if ($isFilterd)
                <a
                    href="#"
                    @class([
                        'pg-no-records__reset-filters',
                        $renderThemeClass(
                            'no-records.reset-filters',
                            'text-fg-brand font-medium hover:underline'),
                    ])
                    wire:click.prevent="resetFilters"
                >{{ __('Reset filters') }}</a>
            @endif
            @if ($isSearched)
                <a
                    href="#"
                    @class([
                        'pg-no-records__reset-search',
                        $renderThemeClass(
                            'no-records.reset-search',
                            'text-fg-brand font-medium hover:underline'),
                    ])
                    wire:click.prevent="resetSearch"
                >
                    {{ __('Reset search') }}
                </a>
            @endif
        </span>
    @else
        {{ $noRecordsMessage }}
    @endif
</p>
