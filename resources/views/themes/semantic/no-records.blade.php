<p @class(['pg-no-records', $renderThemeClass('no-records')])>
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
                    $renderThemeClass('no-records.reset-filters'),
                ])
                wire:click.prevent="resetFilters"
            >{{ __('Reset filters') }}</a>
        @endif
        @if ($isSearched)
            <a
                href="#"
                @class([
                    'pg-no-records__reset-search',
                    $renderThemeClass('no-records.reset-search'),
                ])
                wire:click.prevent="resetSearch"
            >
                {{ __('Reset search') }}
            </a>
        @endif
    @else
        {{ $noRecordsMessage }}
    @endif
</p>
