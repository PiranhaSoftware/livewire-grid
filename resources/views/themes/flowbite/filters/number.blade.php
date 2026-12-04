<div @class([
    'pg-filters__number-filter',
    $renderThemeClass('filters.number-filter', 'flex gap-2'),
])>
    @if (in_array($operator, ['between', 'min'], true))
        <input
            type="number"
            @class([
                'pg-filters__number-filter__min-input',
                $renderThemeClass(
                    'filters.number-filter.min-input',
                    'bg-neutral-secondary-medium min-w-20 border-default-medium text-heading rounded-base focus:ring-brand focus:border-brand shadow-xs placeholder:text-body block h-10 w-full border px-2.5 py-2 text-sm'),
            ])
            step="any"
            wire:model.live="{{ $filterValueKey($column, $i) }}.min"
            placeholder="{{ $operator === 'between' ? __('Min') : $filter->label }}"
        >
    @endif
    @if (in_array($operator, ['between', 'max'], true))
        <input
            type="number"
            @class([
                'pg-filters__number-filter__max-input',
                $renderThemeClass(
                    'filters.number-filter.max-input',
                    'bg-neutral-secondary-medium min-w-20 border-default-medium text-heading rounded-base focus:ring-brand focus:border-brand shadow-xs placeholder:text-body block h-10 w-full border px-2.5 py-2 text-sm'),
            ])
            step="any"
            wire:model.live="{{ $filterValueKey($column, $i) }}.max"
            placeholder="{{ $operator === 'between' ? __('Max') : $filter->label }}"
        >
    @endif
</div>

{{ $renderFilterErrors($column, $i) }}
