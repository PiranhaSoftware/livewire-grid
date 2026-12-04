<select
    @class([
        'pg-filters__boolean-filter',
        $renderThemeClass(
            'filters.boolean-filter',
            'has-[option:first-child:checked]:text-grid-content/50 bg-grid-100 border-grid-300 focus:ring-grid-primary focus:border-grid-primary placeholder:text-grid-content/50 block h-9 w-full max-w-xs rounded border px-2.5 py-1.5 text-sm focus:outline-none'),
    ])
    wire:model.live="{{ $filterValueKey($column, $i) }}"
>
    <option value="">{{ $filter->label }}</option>
    @foreach ($filter->options ?: ['1' => __('Yes'), '0' => __('No')] as $value => $label)
        <option value="{{ $value }}">{{ $label }}</option>
    @endforeach
</select>

{{ $renderFilterErrors($column, $i) }}
