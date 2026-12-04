<select
    @class([
        'pg-filters__boolean-filter',
        $renderThemeClass(
            'filters.boolean-filter',
            'has-[option:first-child:checked]:text-body bg-neutral-secondary-medium border-default-medium text-heading rounded-base focus:ring-brand focus:border-brand shadow-xs placeholder:text-body block h-10 w-full border px-3 py-2.5 text-sm min-w-20'),
    ])
    wire:model.live="{{ $filterValueKey($column, $i) }}"
>
    <option value="">{{ $filter->label }}</option>
    @foreach ($filter->options ?: ['1' => __('Yes'), '0' => __('No')] as $value => $label)
        <option value="{{ $value }}">{{ $label }}</option>
    @endforeach
</select>

{{ $renderFilterErrors($column, $i) }}
