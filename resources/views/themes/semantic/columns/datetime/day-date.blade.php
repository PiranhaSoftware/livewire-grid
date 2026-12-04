@php
    if (!$value instanceof Carbon\Carbon) {
        $value = Carbon\Carbon::parse($value);
    }
@endphp

<time datetime="{{ $value->toW3cString() }}">
    {{ $value->toFormattedDayDateString() }}
</time>
