<div
    @class(['piranha-grid', $renderThemeClass('piranha-grid')])
    {{ $attributes->merge($elementAttributes)->except(['class', 'x-data', 'x-on:toggle-filters.stop']) }}
    x-data="{
        showFilters: @js(!$hasConcern('toolbar')),
        openFilterModal: null,
        isFilterModalOpen(id) {
            return this.openFilterModal !== null &&
                this.openFilterModal === id;
        },
    }"
    x-on:toggle-filters.stop="showFilters = !showFilters"
>
    @if ($hasConcern('toolbar'))
        {!! $renderToolbar() !!}
    @endif

    @php
        $showTable = count($dataset) > 0 || ($hasActiveFilters ?? false);
    @endphp

    @if ($showTable)
        {!! $renderTheme('table') !!}

        @foreach ($columns as $column)
            <div wire:key="{{ $columnKey($column) }}">
                @if ($hasConcern('advanced-filtering') && $column->filter !== null)
                    {!! $renderTheme('concerns.advanced-filtering.modal', compact('column')) !!}
                @endif
            </div>
        @endforeach
    @endif

    @if (count($dataset) === 0)
        {!! $renderTheme('no-records') !!}
    @endif
</div>
