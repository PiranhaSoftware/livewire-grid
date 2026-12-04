<flux:table.columns
    @class($renderThemeClass('table.thead', 'bg-zinc-200 dark:bg-zinc-900'))
    sticky
>
    @foreach ($columns as $column)
        <flux:table.column
            @class([
                $renderThemeClass('table.thead.th'),
                $column->label->renderClass(),
            ])
            wire:key="{{ $columnKey($column) }}"
        >
            <div class="flex w-full items-center justify-between">
                {!! $renderTheme('table.column-label', compact('column')) !!}
            </div>
        </flux:table.column>
    @endforeach
    @if ($hasConcern('filtering'))
        {!! $renderTheme('concerns.filtering.table.row') !!}
    @endif
</flux:table.columns>
