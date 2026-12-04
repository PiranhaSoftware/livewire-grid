<div
    x-data="{ modalId: @js($filterModalId($column)) }"
    x-effect="isFilterModalOpen(modalId) ? $flux.modal(modalId).show() : $flux.modal(modalId).close()"
>
    <flux:modal
        @class([
            'pg-filtering__advanced-modal',
            $renderThemeClass('filtering.advanced-modal', 'w-full sm:max-w-lg'),
        ])
        :name="$filterModalId($column)"
        x-on:close="if (openFilterModal === modalId) openFilterModal = null"
        x-on:cancel="if (openFilterModal === modalId) openFilterModal = null"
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
                <flux:select
                    size="sm"
                    wire:model.live="{{ $filterModeKey($column) }}"
                    required
                >
                    @foreach ($filterModeOptions as $value => $label)
                        <flux:select.option value="{{ $value }}">{{ $label }}</flux:select.option>
                    @endforeach
                </flux:select>
            </label>

            @php
                $columnFilters = $filtersByColumn($column);
            @endphp

            @if (count($columnFilters) > 0)
                <flux:separator
                    class="mt-6"
                    :text="__('Filters')"
                />
            @else
                <flux:text
                    class="mt-4 text-sm"
                    variant="subtle"
                >
                    {{ __('Add a filter to start filtering on the :column column.', [
                        'column' => $column->label->text,
                    ]) }}
                </flux:text>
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
                        <flux:select
                            size="sm"
                            wire:model.live="{{ $filterOperatorKey($column, $i) }}"
                            required
                        >
                            @foreach ($column->filter->operators as $operator => $label)
                                <flux:select.option value="{{ $operator }}">{{ $label }}
                                </flux:select.option>
                            @endforeach
                        </flux:select>
                    </label>
                    <label @class([
                        'pg-filtering__advanced-modal__filter__value',
                        $renderThemeClass('filtering.advanced-modal.filter.value', 'w-full'),
                    ])>
                        <span class="sr-only">{{ __('Value') }}</span>
                        {!! $renderFilter($column, $i) !!}
                    </label>
                    <flux:button
                        @class([
                            'pg-filtering__advanced-modal__filter__remove-filter',
                            $renderThemeClass(
                                'filtering.advanced-modal.filter.remove-filter',
                                'cursor-pointer'),
                        ])
                        variant="danger"
                        size="sm"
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
                    </flux:button>
                </div>
            @endforeach

        </div>

        <div @class([
            'pg-filtering__advanced-modal__actions',
            $renderThemeClass(
                'filtering.advanced-modal.actions',
                'flex items-center justify-between space-x-2 pt-6'),
        ])>
            <flux:button
                @class([
                    'pg-filtering__advanced-modal__add-filter',
                    $renderThemeClass('filtering.advanced-modal.add-filter', 'cursor-pointer'),
                ])
                variant="primary"
                size="sm"
                wire:click="{{ $filterAddAction($column) }}"
                wire:target="{{ $filterAddAction($column) }}"
                wire:loading.attr="disabled"
                wire:loading.class="loading"
            >
                {{ __('Add Filter') }}
            </flux:button>
            <flux:button
                @class([
                    'pg-filtering__advanced-modal__close',
                    $renderThemeClass('filtering.advanced-modal.close', 'cursor-pointer'),
                ])
                size="sm"
                @click="openFilterModal = null"
            >
                @if ($hasActiveFilters)
                    {{ __('Close & Apply') }}
                @else
                    {{ __('Close') }}
                @endif
            </flux:button>
        </div>
    </flux:modal>
</div>
