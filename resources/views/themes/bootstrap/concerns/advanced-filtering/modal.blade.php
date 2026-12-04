<div
    x-data="{ modalId: @js($filterModalId($column)) }"
    x-effect="
        if (openFilterModal === modalId) {
            if (!$refs.filterDialog.open) $refs.filterDialog.showModal();
        } else if ($refs.filterDialog.open) {
            $refs.filterDialog.close();
        }
    "
>
    <dialog
        @class([
            'pg-filtering__advanced-modal',
            $renderThemeClass('filtering.advanced-modal', 'dialog'),
        ])
        x-ref="filterDialog"
        :aria-labelledby="modalId + '-advanced-filter-title'"
        @close="if (openFilterModal === modalId) openFilterModal = null"
        @click="if ($event.target === $el) $el.close()"
        wire:ignore.self
    >
        <div class="dialog-header">
            <h1
                @class([
                    'pg-filtering__advanced-modal__heading',
                    $renderThemeClass('filtering.advanced-modal.heading', 'dialog-title'),
                ])
                :id="modalId + '-advanced-filter-title'"
            >
                {{ __('Filter :column Column', ['column' => $column->label->text]) }}
            </h1>
            <button
                class="btn-close"
                type="button"
                aria-label="Close"
                @click="openFilterModal = null"
            ></button>
        </div>

        <div class="dialog-body">
            <label @class([
                'pg-filtering__advanced-modal__mode',
                $renderThemeClass('filtering.advanced-modal.mode', 'w-100'),
            ])>
                <span class="visually-hidden">{{ __('Mode') }}</span>
                <select
                    class="form-control form-control-sm w-100"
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
                <div class="border-bottom mt-7 border-2 pb-1">
                    <div class="fg-2 fs-sm fw-medium">{{ __('Filters') }}</div>
                </div>
            @else
                <p class="fg-2 fs-sm mt-5">
                    {{ __('Add a filter to start filtering on the :column column.', [
                        'column' => $column->label->text,
                    ]) }}
                </p>
            @endif

            <div class="mt-3 space-y-3">
                @foreach ($columnFilters as $i => $filter)
                    <div
                        @class([
                            'pg-filtering__advanced-modal__filter',
                            $renderThemeClass(
                                'filtering.advanced-modal.filter',
                                'd-flex align-items-center space-x-3'),
                        ])
                        wire:key="{{ $columnKey($column) }}-advanced-filter-{{ $i }}"
                        wire:target="{{ $filterRemoveAction($column, $i) }}"
                        wire:loading.remove
                    >
                        <label @class([
                            'pg-filtering__advanced-modal__filter__operator',
                            $renderThemeClass('filtering.advanced-modal.filter.operator', 'w-12'),
                        ])>
                            <span class="visually-hidden">{{ __('Operator') }}</span>
                            <select
                                class="form-control form-control-sm"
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
                            $renderThemeClass('filtering.advanced-modal.filter.value', 'w-100'),
                        ])>
                            <span class="visually-hidden">{{ __('Value') }}</span>
                            {!! $renderFilter($column, $i) !!}
                        </label>
                        <button
                            @class([
                                'pg-filtering__advanced-modal__filter__remove-filter',
                                $renderThemeClass(
                                    'filtering.advanced-modal.filter.remove-filter',
                                    'btn-solid theme-danger btn-sm'),
                            ])
                            wire:click="{{ $filterRemoveAction($column, $i) }}"
                            wire:target="{{ $filterRemoveAction($column, $i) }}"
                            wire:loading.attr="disabled"
                            wire:loading.class="loading"
                        >
                            <span class="visually-hidden">{{ __('Remove Filter') }}</span>
                            <svg
                                class="h-1 w-1"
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
        </div>

        <div @class([
            'pg-filtering__advanced-modal__actions',
            $renderThemeClass(
                'filtering.advanced-modal.actions',
                'dialog-footer justify-content-between'),
        ])>
            <button
                @class([
                    'pg-filtering__advanced-modal__add-filter',
                    $renderThemeClass(
                        'filtering.advanced-modal.add-filter',
                        'btn-solid theme-primary btn-sm'),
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
                        'btn-solid theme-secondary btn-sm'),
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
    </dialog>
</div>
