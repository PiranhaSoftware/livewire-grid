<input
    type="text"
    @class([
        'pg-filters__text-filter',
        $renderThemeClass('filters.text-filter'),
    ])
    wire:model.live="{{ $filterValueKey($column, $i) }}"
    placeholder="{{ $filter->label }}"
>

{{ $renderFilterErrors($column, $i) }}
