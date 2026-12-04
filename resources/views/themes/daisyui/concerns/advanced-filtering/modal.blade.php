<dialog
    @class([
        'pg-filtering__advanced-modal',
        $renderThemeClass('filtering.advanced-modal', 'modal z-30'),
    ])
    :class="{ 'modal-open': isFilterModalOpen(@js($filterModalId($column))) }"
>
    <div class="modal-box">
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
                    class="select select-bordered select-sm w-full"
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
                <div class="divider mt-6 text-sm">{{ __('Filters') }}</div>
            @else
                <p class="text-base-content/70 mt-4 text-sm">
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
                            class="select select-bordered select-sm"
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
                                'btn btn-error btn-sm'),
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
                'modal-action justify-between'),
        ])>
            <button
                @class([
                    'pg-filtering__advanced-modal__add-filter',
                    $renderThemeClass(
                        'filtering.advanced-modal.add-filter',
                        'btn btn-primary btn-sm'),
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
                        'btn btn-neutral btn-sm'),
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
</dialog>
