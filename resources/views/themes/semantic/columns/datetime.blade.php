@php
    $datetime = $normalizeData($value, 'value');

    $datetime->format ??= 'Y-m-d H:i:s';

    if (!$datetime->value instanceof Carbon\Carbon) {
        $datetime->value = Carbon\Carbon::parse($value);
    }
@endphp

<time datetime="{{ $datetime->value->toW3cString() }}">
    {{ $datetime->value->format($datetime->format) }}
</time>
