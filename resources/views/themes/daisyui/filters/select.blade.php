<select
    @class([
        'pg-filters__select-filter',
        $renderThemeClass(
            'filters.select-filter',
            'has-[option:first-child:checked]:text-base-content/50 select select-bordered select-sm w-full max-w-xs'),
    ])
    wire:model.live="{{ $filterValueKey($column, $i) }}"
>
    <option value="">{{ $filter->label }}</option>
    @foreach ($filter->options as $value => $label)
        <option value="{{ $value }}">{{ $label }}</option>
    @endforeach
</select>

{{ $renderFilterErrors($column, $i) }}
