<select
    @class([
        'pg-filters__select-filter',
        $renderThemeClass('filters.select-filter'),
    ])
    wire:model.live="{{ $filterValueKey($column, $i) }}"
>
    <option value="">{{ $filter->label }}</option>
    @foreach ($filter->options as $value => $label)
        <option value="{{ $value }}">{{ $label }}</option>
    @endforeach
</select>

{{ $renderFilterErrors($column, $i) }}
