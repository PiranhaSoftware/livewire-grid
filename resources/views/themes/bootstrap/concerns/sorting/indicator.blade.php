@php
    $dir = $sortDir($column);
@endphp
@if ($dir === 'asc')
    <svg
        aria-hidden="true"
        @class([
            'pg-sorting-label__asc-icon',
            $renderThemeClass('sorting-label.asc-icon', 'fg-info h-1 w-1'),
        ])
        xmlns="http://www.w3.org/2000/svg"
        fill="none"
        viewBox="0 0 24 24"
    >
        <path
            stroke="currentColor"
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="m16 14-4-4-4 4"
        />
    </svg>
    <span class="visually-hidden">({{ __('Sort Descending') }})</span>
@elseif ($dir === 'desc')
    <svg
        aria-hidden="true"
        @class([
            'pg-sorting-label__desc-icon',
            $renderThemeClass('sorting-label.desc-icon', 'fg-warning h-1 w-1'),
        ])
        xmlns="http://www.w3.org/2000/svg"
        fill="none"
        viewBox="0 0 24 24"
    >
        <path
            stroke="currentColor"
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="m8 10 4 4 4-4"
        />
    </svg>
    <span class="visually-hidden">({{ __('Sort Ascending') }})</span>
@else
    <svg
        aria-hidden="true"
        @class([
            'pg-sorting-label__sort-icon',
            $renderThemeClass('sorting-label.sort-icon', 'h-1 w-1'),
        ])
        xmlns="http://www.w3.org/2000/svg"
        fill="none"
        viewBox="0 0 24 24"
    >
        <path
            stroke="currentColor"
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="m8 15 4 4 4-4m0-6-4-4-4 4"
        />
    </svg>
    <span class="visually-hidden">({{ __('Sort Ascending') }})</span>
@endif
