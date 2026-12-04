<a
    @class([
        'pg-components__link',
        $renderThemeClass('components.link', 'link'),
        $link->class ?? null,
    ])
    {!! $generateAttributes($link, ['text', 'class']) !!}
>
    {{ $link->text }}
</a>
