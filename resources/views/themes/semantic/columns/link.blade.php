@php
    $link = $normalizeData($value, 'href');

    $link->text ??= $link->href;
@endphp

{!! $renderTheme('components.link', compact('link')) !!}
