<div @class(
    $renderThemeClass(
        'table.outer-container',
        'bg-base-100 text-base-content rounded-box overflow-hidden'))>
    <div
        id="{{ $tableName }}"
        @class($renderThemeClass('table.container', 'relative overflow-x-auto'))
        wire:ignore.self
    >
        <table @class($renderThemeClass('table', 'table table-pin-rows'))>
            {!! $renderTheme('table.thead') !!}
            {!! $renderTheme('table.tbody') !!}
            {!! $renderTheme('table.tfoot') !!}
        </table>
    </div>
</div>
