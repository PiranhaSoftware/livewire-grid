<flux:select
    @class([
        'pg-filters__select-filter',
        $renderThemeClass(
            'filters.select-filter',
            'has-[option:first-child:checked]:text-zinc-400'),
    ])
    size="sm"
    wire:model.live="{{ $filterValueKey($column, $i) }}"
>
    <flux:select.option value="">{{ $filter->label }}</flux:select.option>
    @foreach ($filter->options as $value => $label)
        <flux:select.option value="{{ $value }}">{{ $label }}</flux:select.option>
    @endforeach
</flux:select>

{{ $renderFilterErrors($column, $i) }}
