@php
    $value = Illuminate\Support\Arr::wrap($value);

    $tags = collect($value)->map(fn($tag) => $normalizeData($tag, 'text'));
@endphp

{!! $renderTheme('components.tags', compact('tags')) !!}
