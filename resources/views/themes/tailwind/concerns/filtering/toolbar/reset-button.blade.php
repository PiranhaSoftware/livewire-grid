@if ($hasActiveFilters)
    <button
        type="button"
        @class([
            'pg-filtering__reset-filters',
            $renderThemeClass(
                'filtering.reset-filters',
                'bg-grid-300 hover:bg-grid-primary focus:ring-grid-primary text-grid-content hover:text-grid-primary-content cursor-pointer rounded border border-transparent px-3 py-2 text-xs transition-colors focus:outline-none focus:ring-2'),
        ])
        wire:click="resetFilters"
        wire:target="resetFilters"
        wire:loading.attr="disabled"
    >
        <svg
            class="size-4 text-red-700 dark:text-red-400"
            aria-hidden="true"
            xmlns="http://www.w3.org/2000/svg"
            width="24"
            height="24"
            fill="none"
            viewBox="0 0 24 24"
        >
            <path
                d="m11 18-0.8536-0.8536c-0.0937-0.0937-0.1464-0.2209-0.1464-0.3535v-4.4172c0-0.2422-0.08794-0.4762-0.24744-0.6585l-5.3014-6.0587c-0.56576-0.64658-0.10658-1.6585 0.75258-1.6585h13.551c0.8658 0 1.3225 1.0254 0.7433 1.669l-2.9979 3.331"
                stroke="currentColor"
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
            />
            <path
                d="m13.945 19.835 6.8144-6.8487m0.03424 6.8487-6.8144-6.8487"
                stroke="currentColor"
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
            />
        </svg>
        <span class="sr-only">{{ __('Reset Filters') }}</span>
    </button>
@endif
