<input
    type="text"
    @class([
        'pg-filters__text-filter',
        $renderThemeClass(
            'filters.text-filter',
            'bg-neutral-secondary-medium border-default-medium text-heading rounded-base focus:ring-brand focus:border-brand shadow-xs placeholder:text-body block h-10 w-full border px-2.5 py-2 text-sm min-w-20'),
    ])
    wire:model.live="{{ $filterValueKey($column, $i) }}"
    placeholder="{{ $filter->label }}"
>

{{ $renderFilterErrors($column, $i) }}
