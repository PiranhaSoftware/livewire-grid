@php
    $link = $normalizeData($value, 'text');

    $link->href ??= 'mailto:' . ($link->email ?? $link->text);

    $link->class = implode(' ', array_filter(['email', $link->class ?? null]));

    $link->except ??= ['email', 'text'];
@endphp

{!! $renderTheme('components.link', compact('link')) !!}
