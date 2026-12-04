<div
    id="{{ $tableName }}"
    @class(
        $renderThemeClass(
            'table.container',
            'bg-neutral-primary-soft shadow-xs rounded-base border-default relative overflow-x-auto border'))
    wire:ignore.self
>
    <table @class(
        $renderThemeClass(
            'table',
            'text-body w-full text-left text-sm rtl:text-right'))>
        {!! $renderTheme('table.thead') !!}
        {!! $renderTheme('table.tbody') !!}
        {!! $renderTheme('table.tfoot') !!}
    </table>
</div>
