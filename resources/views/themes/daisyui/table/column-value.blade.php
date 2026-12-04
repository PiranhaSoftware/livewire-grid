@php
    $value = $transformColumn($row, $column);
@endphp

@if ($shouldRenderColumn($value, $row, $column))
    <div @class(['pg-values__value', $renderThemeClass('values.value')])>
        {!! $renderColumn($value, $row, $column) !!}
    </div>
@else
    <span @class([
        'pg-values__no-value',
        $renderThemeClass('values.no-value', 'text-base-content/50'),
    ])>{!! $noValue !!}</span>
@endif
