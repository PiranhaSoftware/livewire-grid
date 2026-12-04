<input
    type="text"
    @class([
        'pg-filters__text-filter',
        $renderThemeClass(
            'filters.text-filter',
            'input input-bordered input-sm w-full max-w-xs'),
    ])
    wire:model.live="{{ $filterValueKey($column, $i) }}"
    placeholder="{{ $filter->label }}"
>

{{ $renderFilterErrors($column, $i) }}
