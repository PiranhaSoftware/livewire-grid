@php
    $attributes = $getAttributeBag($link, ['text', 'class']);
@endphp

<flux:link
    @class([
        'pg-components__link',
        $renderThemeClass('components.link', 'underline'),
        $link->class ?? null,
    ])
    {{ $attributes }}
>
    {{ $link->text }}
</flux:link>
