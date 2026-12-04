<div
    id="{{ $tableName }}"
    @class($renderThemeClass('table.container', 'table-responsive'))
    wire:ignore.self
>
    <table @class($renderThemeClass('table', 'mb-0 table'))>
        {!! $renderTheme('table.thead') !!}
        {!! $renderTheme('table.tbody') !!}
        {!! $renderTheme('table.tfoot') !!}
    </table>
</div>
