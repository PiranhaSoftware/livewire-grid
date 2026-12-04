<div @class([
    'pg-columns__actions',
    $renderThemeClass('columns.actions', 'flex items-center justify-end'),
])>
    {!! $renderActions($row, $column) !!}
</div>
