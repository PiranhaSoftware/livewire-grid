<flux:callout
    role="alert"
    @class(['pg-no-records', $renderThemeClass('no-records', 'mt-4')])
>
    <x-slot:icon>
        <svg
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
    </x-slot:icon>

    @php
        $isFiltered = ($hasConcern('filtering') || $hasConcern('advanced-filtering')) && $hasActiveFilters;
        $isSearched = $hasConcern('search') && $hasActiveSearch;
    @endphp

    @if ($isFiltered || $isSearched)
        {{ $noResultsMessage }}
        <x-slot:actions>
            @if ($isFiltered)
                <flux:button
                    @class([
                        'pg-no-records__reset-filters',
                        $renderThemeClass('no-records.reset-filters'),
                    ])
                    size="sm"
                    wire:click.prevent="resetFilters"
                >{{ __('Reset Filters') }}</flux:button>
            @endif
            @if ($isSearched)
                <flux:button
                    @class([
                        'pg-no-records__reset-search',
                        $renderThemeClass('no-records.reset-search'),
                    ])
                    size="sm"
                    wire:click.prevent="resetSearch"
                >
                    {{ __('Reset Search') }}
                </flux:button>
            @endif
        </x-slot:action>
    @else
        {{ $noRecordsMessage }}
    @endif
</flux:callout>
