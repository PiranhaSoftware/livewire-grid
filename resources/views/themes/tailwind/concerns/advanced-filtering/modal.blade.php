<div
    role="dialog"
    aria-modal="true"
    tabindex="-1"
    @class([
        'pg-filtering__advanced-modal',
        $renderThemeClass(
            'filtering.advanced-modal',
            'bg-grid-300/70 fixed inset-0 z-50 flex items-center justify-center overflow-y-auto overflow-x-hidden p-4 sm:p-6'),
    ])
    x-cloak
    x-show="isFilterModalOpen(@js($filterModalId($column)))"
    x-transition
    :aria-hidden="isFilterModalOpen(@js($filterModalId($column))) ? 'false' : 'true'"
>
    <div
        class="bg-grid-200 border-grid-300 relative w-full rounded-lg border p-4 shadow-xl sm:max-w-lg sm:p-6"
        @click.outside="openFilterModal = null"
    >

        <h3 @class([
            'pg-filtering__advanced-modal__heading',
            $renderThemeClass('filtering.advanced-modal.heading', 'font-bold'),
        ])>
            {{ __('Filter :column Column', ['column' => $column->label->text]) }}
        </h3>

        <div class="mt-6 space-y-4">
            <label @class([
                'pg-filtering__advanced-modal__mode',
                $renderThemeClass('filtering.advanced-modal.mode', 'w-full'),
            ])>
                <span class="sr-only">{{ __('Mode') }}</span>
                <select
                    class="bg-grid-100 border-grid-300 focus:ring-grid-primary focus:border-grid-primary placeholder:text-grid-content/50 block h-9 w-full w-full rounded border px-2.5 py-1.5 text-sm focus:outline-none"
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
                <div class="border-grid-300 mt-6 border-b-2 pb-1">
                    <div class="text-grid-content/70 text-sm font-medium">{{ __('Filters') }}</div>
                </div>
            @else
                <p class="text-grid-content/70 mt-4 text-sm">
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
                            class="bg-grid-100 border-grid-300 focus:ring-grid-primary focus:border-grid-primary placeholder:text-grid-content/50 block h-9 w-full max-w-xs rounded border px-2.5 py-1.5 text-sm focus:outline-none"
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
                                'cursor-pointer rounded border border-transparent bg-red-300 px-3 py-2 text-xs text-red-900 transition-colors hover:bg-red-500 hover:text-red-100 focus:outline-none focus:ring-2 focus:ring-red-500'),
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
                'flex items-center justify-between space-x-2 pt-6'),
        ])>
            <button
                @class([
                    'pg-filtering__advanced-modal__add-filter',
                    $renderThemeClass(
                        'filtering.advanced-modal.add-filter',
                        'bg-grid-primary focus:ring-grid-primary text-grid-primary-content cursor-pointer rounded border border-transparent px-3 py-2 text-xs transition-colors focus:outline-none focus:ring-2'),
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
                        'bg-grid-300 hover:bg-grid-primary focus:ring-grid-primary text-grid-content hover:text-grid-primary-content cursor-pointer rounded border border-transparent px-3 py-2 text-xs transition-colors focus:outline-none focus:ring-2'),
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
