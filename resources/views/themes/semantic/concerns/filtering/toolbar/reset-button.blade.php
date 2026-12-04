<button
    type="button"
    @class([
        'pg-filtering__reset-filters',
        $renderThemeClass('filtering.reset-filters'),
    ])
    wire:click="resetFilters"
    wire:target="resetFilters"
    wire:loading.attr="disabled"
>{{ __('Reset Filters') }}</button>
