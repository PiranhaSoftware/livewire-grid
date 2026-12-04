<div @class([
    'pg-filters__time-filter',
    $renderThemeClass('filters.time-filter', 'flex gap-2'),
])>
    @if (in_array($operator, ['between', 'from'], true))
        <input
            type="time"
            aria-label="{{ $operator === 'between' ? __('From') : $filter->label }}"
            @class([
                'pg-filters__time-filter__from-input',
                $renderThemeClass(
                    'filters.time-filter.from-input',
                    'bg-neutral-secondary-medium min-w-20 border-default-medium text-heading rounded-base focus:ring-brand focus:border-brand shadow-xs placeholder:text-body block h-10 w-full border px-2.5 py-2 text-sm'),
            ])
            wire:model.live="{{ $filterValueKey($column, $i) }}.from"
        >
    @endif
    @if (in_array($operator, ['between', 'until'], true))
        <input
            type="time"
            aria-label="{{ $operator === 'between' ? __('To') : $filter->label }}"
            @class([
                'pg-filters__time-filter__to-input',
                $renderThemeClass(
                    'filters.time-filter.to-input',
                    'bg-neutral-secondary-medium min-w-20 border-default-medium text-heading rounded-base focus:ring-brand focus:border-brand shadow-xs placeholder:text-body block h-10 w-full border px-2.5 py-2 text-sm'),
            ])
            wire:model.live="{{ $filterValueKey($column, $i) }}.to"
        >
    @endif
</div>

{{ $renderFilterErrors($column, $i) }}
