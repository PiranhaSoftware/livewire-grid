<button
    @class([
        'pg-sorting-label',
        $renderThemeClass('sorting-label', 'flex cursor-pointer items-center'),
    ])
    wire:click="{{ $toggleSortAction($column) }}"
    wire:target="{{ $toggleSortAction($column) }}"
    wire:loading.attr="disabled"
    wire:loading.class="opacity-50"
>
    {!! $renderLabel($column->label, $column) !!}
    <div class="ml-1">
        {!! $renderTheme('concerns.sorting.indicator', compact('column')) !!}
    </div>
</button>
