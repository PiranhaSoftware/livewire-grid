<div @class(
    $renderThemeClass(
        'table.outer-container',
        'bg-grid-300/20 text-grid-content outline-grid-300 overflow-auto rounded outline'))>
    <div
        id="{{ $tableName }}"
        @class($renderThemeClass('table.container', 'relative overflow-x-auto'))
        wire:ignore.self
    >
        <table @class($renderThemeClass('table', 'w-full table-auto border-collapse text-sm'))>
            {!! $renderTheme('table.thead') !!}
            {!! $renderTheme('table.tbody') !!}
            {!! $renderTheme('table.tfoot') !!}
        </table>
    </div>
</div>
