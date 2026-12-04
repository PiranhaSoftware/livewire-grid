<select
    @class([
        'pg-filters__boolean-filter',
        $renderThemeClass(
            'filters.boolean-filter',
            'has-[option:first-child:checked]:text-base-content/50 select select-bordered select-sm w-full max-w-xs'),
    ])
    wire:model.live="{{ $filterValueKey($column, $i) }}"
>
    <option value="">{{ $filter->label }}</option>
    @foreach ($filter->options ?: ['1' => __('Yes'), '0' => __('No')] as $value => $label)
        <option value="{{ $value }}">{{ $label }}</option>
    @endforeach
</select>

{{ $renderFilterErrors($column, $i) }}
