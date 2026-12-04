@php
    $html = $value instanceof Illuminate\Contracts\Support\Htmlable ? $value->toHtml() : $value->render();
@endphp

{!! $html !!}
