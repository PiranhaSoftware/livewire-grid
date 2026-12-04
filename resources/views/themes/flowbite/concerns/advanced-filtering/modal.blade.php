<div
    role="dialog"
    aria-modal="true"
    tabindex="-1"
    @class([
        'pg-filtering__advanced-modal',
        $renderThemeClass(
            'filtering.advanced-modal',
            'fixed inset-0 z-50 flex items-center justify-center overflow-y-auto overflow-x-hidden p-4 md:p-6'),
    ])
    x-cloak
    x-show="isFilterModalOpen(@js($filterModalId($column)))"
    x-transition
    :aria-hidden="isFilterModalOpen(@js($filterModalId($column))) ? 'false' : 'true'"
>
    <div
        class="bg-neutral-primary-soft border-default rounded-base relative w-full border p-4 shadow-sm sm:max-w-xl md:p-6"
        @click.outside="openFilterModal = null"
    >

        <div class="border-default flex items-center justify-between border-b pb-4">
            <h3 @class([
                'pg-filtering__advanced-modal__heading',
                $renderThemeClass(
                    'filtering.advanced-modal.heading',
                    'text-heading font-medium'),
            ])>
                {{ __('Filter :column Column', ['column' => $column->label->text]) }}
            </h3>
            <button
                class="text-body hover:bg-neutral-tertiary hover:text-heading rounded-base ms-auto inline-flex size-8 cursor-pointer items-center justify-center bg-transparent text-sm"
                type="button"
                @click="openFilterModal = null"
            >
                <svg
                    class="size-5"
                    aria-hidden="true"
                    xmlns="http://www.w3.org/2000/svg"
                    width="24"
                    height="24"
                    fill="none"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke="currentColor"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M6 18 17.94 6M18 18 6.06 6"
                    />
                </svg>
                <span class="sr-only">Close modal</span>
            </button>
        </div>

        <div class="mt-6 space-y-4">
            <label @class([
                'pg-filtering__advanced-modal__mode',
                $renderThemeClass('filtering.advanced-modal.mode', 'w-full'),
            ])>
                <span class="sr-only">{{ __('Mode') }}</span>
                <select
                    class="bg-neutral-secondary-medium border-default-medium text-heading rounded-base focus:ring-brand focus:border-brand shadow-xs placeholder:text-body block h-10 w-full border px-3 py-2.5 text-sm"
                    wire:model.live="{{ $filterModeKey($column) }}"
                    required
                >
                    @foreach ($filterModeOptions as $value => $label)
                        <option value="{{ $value }}">{{ $label }}</option>
                    @endforeach
                </select>
            </label>

            @php
                $columnFilters = $filtersByColumn($column);
            @endphp

            @if (count($columnFilters) > 0)
                <div class="border-default mt-6 border-b-2 pb-2">
                    <div class="text-heading text-sm font-medium">{{ __('Filters') }}</div>
                </div>
            @else
                <p class="text-body mt-4 text-sm">
                    {{ __('Add a filter to start filtering on the :column column.', [
                        'column' => $column->label->text,
                    ]) }}
                </p>
            @endif

            @foreach ($columnFilters as $i => $filter)
                <div
                    @class([
                        'pg-filtering__advanced-modal__filter',
                        $renderThemeClass(
                            'filtering.advanced-modal.filter',
                            'flex items-center space-x-2'),
                    ])
                    wire:key="{{ $columnKey($column) }}-advanced-filter-{{ $i }}"
                    wire:target="{{ $filterRemoveAction($column, $i) }}"
                    wire:loading.remove
                >
                    <label @class([
                        'pg-filtering__advanced-modal__filter__operator',
                        $renderThemeClass('filtering.advanced-modal.filter.operator', 'w-56'),
                    ])>
                        <span class="sr-only">{{ __('Operator') }}</span>
                        <select
                            class="bg-neutral-secondary-medium border-default-medium text-heading rounded-base focus:ring-brand focus:border-brand shadow-xs placeholder:text-body block h-10 w-full border px-3 py-2.5 text-sm"
                            wire:model.live="{{ $filterOperatorKey($column, $i) }}"
                            required
                        >
                            @foreach ($column->filter->operators as $operator => $label)
                                <option value="{{ $operator }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label @class([
                        'pg-filtering__advanced-modal__filter__value',
                        $renderThemeClass('filtering.advanced-modal.filter.value', 'w-full'),
                    ])>
                        <span class="sr-only">{{ __('Value') }}</span>
                        {!! $renderFilter($column, $i) !!}
                    </label>
                    <button
                        @class([
                            'pg-filtering__advanced-modal__filter__remove-filter',
                            $renderThemeClass(
                                'filtering.advanced-modal.filter.remove-filter',
                                'bg-danger hover:bg-danger-strong focus:ring-neutral-tertiary border-danger shadow-xs rounded-base h-10 cursor-pointer border px-3 py-2 text-sm font-medium leading-5 text-white focus:outline-none focus:ring-2'),
                        ])
                        wire:click="{{ $filterRemoveAction($column, $i) }}"
                        wire:target="{{ $filterRemoveAction($column, $i) }}"
                        wire:loading.attr="disabled"
                        wire:loading.class="loading"
                    >
                        <span class="sr-only">{{ __('Remove Filter') }}</span>
                        <svg
                            class="size-4"
                            aria-hidden="true"
                            xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 24 24"
                        >
                            <path
                                fill="none"
                                stroke="currentColor"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M5 7h14m-9 3v8m4-8v8M10 3h4a1 1 0 0 1 1 1v3H9V4a1 1 0 0 1 1-1ZM6 7h12v13a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V7Z"
                            />
                        </svg>
                    </button>
                </div>
            @endforeach

        </div>

        <div @class([
            'pg-filtering__advanced-modal__actions',
            $renderThemeClass(
                'filtering.advanced-modal.actions',
                'border-default mt-6 flex items-center justify-between space-x-4 border-t pt-4'),
        ])>
            <button
                @class([
                    'pg-filtering__advanced-modal__add-filter',
                    $renderThemeClass(
                        'filtering.advanced-modal.add-filter',
                        'bg-brand hover:bg-brand-strong focus:ring-neutral-tertiary border-brand shadow-xs rounded-base cursor-pointer border px-3 py-2 text-sm font-medium leading-5 text-white focus:outline-none focus:ring-2'),
                ])
                wire:click="{{ $filterAddAction($column) }}"
                wire:target="{{ $filterAddAction($column) }}"
                wire:loading.attr="disabled"
                wire:loading.class="loading"
            >
                {{ __('Add Filter') }}
            </button>
            <button
                @class([
                    'pg-filtering__advanced-modal__close',
                    $renderThemeClass(
                        'filtering.advanced-modal.close',
                        'bg-neutral-primary-medium hover:bg-neutral-secondary-strong focus:ring-neutral-tertiary border-default-medium shadow-xs rounded-base text-body cursor-pointer border px-3 py-2 text-sm font-medium leading-5 focus:outline-none focus:ring-2'),
                ])
                @click="openFilterModal = null"
            >
                @if ($hasActiveFilters)
                    {{ __('Close & Apply') }}
                @else
                    {{ __('Close') }}
                @endif
            </button>
        </div>
    </div>
</div>
