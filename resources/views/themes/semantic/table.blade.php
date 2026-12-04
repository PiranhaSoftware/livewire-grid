<div
    id="{{ $tableName }}"
    @class($renderThemeClass('table.container'))
    wire:ignore.self
>
    <table @class($renderThemeClass('table'))>
        {!! $renderTheme('table.thead') !!}
        {!! $renderTheme('table.tbody') !!}
        {!! $renderTheme('table.tfoot') !!}
    </table>
</div>
