<a
    @class([
        'pg-components__link',
        $renderThemeClass(
            'components.link',
            'text-fg-brand font-medium hover:underline'),
        $link->class ?? null,
    ])
    {!! $generateAttributes($link, ['text', 'class']) !!}
>
    {{ $link->text }}
</a>
