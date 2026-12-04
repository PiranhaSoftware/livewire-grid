<button
    @class(['pg-sorting-label', $renderThemeClass('sorting-label')])
    wire:click="{{ $toggleSortAction($column) }}"
    wire:target="{{ $toggleSortAction($column) }}"
    wire:loading.attr="disabled"
    wire:loading.class="loading"
>
    {!! $renderLabel($column->label, $column) !!}
    <div class="sort-indicator">
        {!! $renderTheme('concerns.sorting.indicator', compact('column')) !!}
    </div>
</button>
