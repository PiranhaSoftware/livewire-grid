<a
    @class([
        'pg-components__link',
        $renderThemeClass(
            'components.link',
            'underline-offset-2 underline-opacity-20 hover:underline-opacity-100'),
        $link->class ?? null,
    ])
    {!! $generateAttributes($link, ['text', 'class']) !!}
>
    {{ $link->text }}
</a>
