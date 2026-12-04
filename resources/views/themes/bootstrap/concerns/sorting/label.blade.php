<button
    @class([
        'pg-sorting-label',
        $renderThemeClass(
            'sorting-label',
            'd-flex align-items-center text-reset border-0 bg-transparent p-0'),
    ])
    wire:click="{{ $toggleSortAction($column) }}"
    wire:target="{{ $toggleSortAction($column) }}"
    wire:loading.attr="disabled"
    wire:loading.class="opacity-50"
>
    {!! $renderLabel($column->label, $column) !!}
    <div class="ms-2">
        {!! $renderTheme('concerns.sorting.indicator', compact('column')) !!}
    </div>
</button>
