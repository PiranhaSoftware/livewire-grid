<dialog
    @class([
        'pg-filtering__advanced-modal',
        $renderThemeClass('filtering.advanced-modal'),
    ])
    :class="{ 'open': isFilterModalOpen(@js($filterModalId($column))) }"
>

    <h3 @class([
        'pg-filtering__advanced-modal__heading',
        $renderThemeClass('filtering.advanced-modal.heading'),
    ])>
        {{ __('Filter :column', ['column' => $column->label->text]) }}
    </h3>

    <label @class([
        'pg-filtering__advanced-modal__mode',
        $renderThemeClass('filtering.advanced-modal.mode'),
    ])>
        <span>{{ __('Mode') }}</span>
        <select
            wire:model.live="{{ $filterModeKey($column) }}"
            required
        >
            @foreach ($filterModeOptions as $value => $label)
                <option value="{{ $value }}">{{ $label }}</option>
            @endforeach
        </select>
    </label>

    <button
        @class([
            'pg-filtering__advanced-modal__add-filter',
            $renderThemeClass('filtering.advanced-modal.add-filter'),
        ])
        wire:click="{{ $filterAddAction($column) }}"
        wire:target="{{ $filterAddAction($column) }}"
        wire:loading.attr="disabled"
        wire:loading.class="loading"
    >
        {{ __('Add Filter') }}
    </button>

    @foreach ($filtersByColumn($column) as $i => $filter)
        <div
            @class([
                'pg-filtering__advanced-modal__filter',
                $renderThemeClass('filtering.advanced-modal.filter'),
            ])
            wire:key="{{ $columnKey($column) }}-advanced-filter-{{ $i }}"
            wire:target="{{ $filterRemoveAction($column, $i) }}"
            wire:loading.remove
        >
            <label @class([
                'pg-filtering__advanced-modal__filter__operator',
                $renderThemeClass('filtering.advanced-modal.filter.operator'),
            ])>
                <span>{{ __('Operator') }}</span>
                <select
                    wire:model.live="{{ $filterOperatorKey($column, $i) }}"
                    wire:target="{{ $filterRemoveAction($column, $i) }}"
                    wire:loading.remove
                    required
                >
                    @foreach ($column->filter->operators as $operator => $label)
                        <option value="{{ $operator }}">{{ $label }}</option>
                    @endforeach
                </select>
            </label>
            <label @class([
                'pg-filtering__advanced-modal__filter__value',
                $renderThemeClass('filtering.advanced-modal.filter.value'),
            ])>
                <span>{{ __('Value') }}</span>
                {!! $renderFilter($column, $i) !!}
            </label>
            <button
                @class([
                    'pg-filtering__advanced-modal__filter__remove-filter',
                    $renderThemeClass('filtering.advanced-modal.filter.remove-filter'),
                ])
                wire:click="{{ $filterRemoveAction($column, $i) }}"
                wire:target="{{ $filterRemoveAction($column, $i) }}"
                wire:loading.attr="disabled"
                wire:loading.class="loading"
            >{{ __('Remove Filter') }}</button>
        </div>
    @endforeach

    <button
        @class([
            'pg-filtering__advanced-modal__close',
            $renderThemeClass('filtering.advanced-modal.close'),
        ])
        @click="openFilterModal = null"
    >{{ __('Close') }}</button>
</dialog>
