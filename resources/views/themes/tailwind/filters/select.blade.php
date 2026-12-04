<select
    @class([
        'pg-filters__select-filter',
        $renderThemeClass(
            'filters.select-filter',
            'bg-grid-100 has-[option:first-child:checked]:text-grid-content/50 border-grid-300 focus:ring-grid-primary focus:border-grid-primary placeholder:text-grid-content/50 block h-9 w-full max-w-xs rounded border px-2.5 py-1.5 text-sm focus:outline-none'),
    ])
    wire:model.live="{{ $filterValueKey($column, $i) }}"
>
    <option value="">{{ $filter->label }}</option>
    @foreach ($filter->options as $value => $label)
        <option value="{{ $value }}">{{ $label }}</option>
    @endforeach
</select>

{{ $renderFilterErrors($column, $i) }}
