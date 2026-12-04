<input
    type="text"
    @class([
        'pg-filters__text-filter',
        $renderThemeClass(
            'filters.text-filter',
            'pg-text-filter bg-grid-100 border-grid-300 focus:ring-grid-primary focus:border-grid-primary placeholder:text-grid-content/50 block h-9 w-full max-w-xs rounded border px-2.5 py-1.5 text-sm focus:outline-none'),
    ])
    wire:model.live="{{ $filterValueKey($column, $i) }}"
    placeholder="{{ $filter->label }}"
>

{{ $renderFilterErrors($column, $i) }}
