<flux:select
    @class([
        'pg-filters__boolean-filter',
        $renderThemeClass(
            'filters.boolean-filter',
            'has-[option:first-child:checked]:text-zinc-400'),
    ])
    size="sm"
    wire:model.live="{{ $filterValueKey($column, $i) }}"
>
    <flux:select.option value="">{{ $filter->label }}</flux:select.option>
    @foreach ($filter->options ?: ['1' => __('Yes'), '0' => __('No')] as $value => $label)
        <flux:select.option value="{{ $value }}">{{ $label }}</flux:select.option>
    @endforeach
</flux:select>

{{ $renderFilterErrors($column, $i) }}
