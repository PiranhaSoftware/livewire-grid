@php
    $dir = $sortDir($column);
@endphp
@if ($dir === 'asc')
    <svg
        aria-hidden="true"
        @class([
            'pg-sorting-label__asc-icon',
            $renderThemeClass(
                'sorting-label.asc-icon',
                'text-blue-700 dark:text-blue-400 size-4'),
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
    <span class="sr-only">({{ __('Sort Descending') }})</span>
@elseif ($dir === 'desc')
    <svg
        aria-hidden="true"
        @class([
            'pg-sorting-label__desc-icon',
            $renderThemeClass(
                'sorting-label.desc-icon',
                'text-yellow-700 dark:text-yellow-400 size-4'),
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
    <span class="sr-only">({{ __('Sort Ascending') }})</span>
@else
    <svg
        aria-hidden="true"
        @class([
            'pg-sorting-label__sort-icon',
            $renderThemeClass('sorting-label.sort-icon', 'text-grid-content size-4'),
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
    <span class="sr-only">({{ __('Sort Ascending') }})</span>
@endif
