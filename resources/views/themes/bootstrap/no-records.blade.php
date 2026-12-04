<div
    role="alert"
    @class([
        'pg-no-records',
        $renderThemeClass('no-records', 'alert theme-info mt-5'),
    ])
>
    <svg
        class="h-1 w-1"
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
        @if ($isFilterd)
            <a
                href="#"
                @class([
                    'pg-no-records__reset-filters',
                    $renderThemeClass(
                        'no-records.reset-filters',
                        'theme-info underline-opacity-20 hover:underline-opacity-100 underline-offset-2'),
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
                        'theme-info underline-opacity-20 hover:underline-opacity-100 underline-offset-2'),
                ])
                wire:click.prevent="resetSearch"
            >
                {{ __('Reset search') }}
            </a>
        @endif
    @else
        {{ $noRecordsMessage }}
    @endif
</div>
