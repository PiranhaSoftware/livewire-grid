<div @class([
    'pg-columns__actions',
    $renderThemeClass(
        'columns.actions',
        'd-flex align-items-center justify-content-end'),
])>
    {!! $renderActions($row, $column) !!}
</div>
