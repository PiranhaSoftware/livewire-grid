<span @class(['pg-components__tags', $renderThemeClass('components.tags')])>
    @foreach ($tags as $tag)
        <span
            @class([
                'pg-components__tags__tag',
                $renderThemeClass('components.tags.tag'),
                'style-' . ($tag->style ?? 'default'),
                'size-' . ($tag->size ?? 'sm'),
                $tag->class ?? null,
            ])
            {!! $generateAttributes($tag, ['text', 'style', 'color', 'size', 'class']) !!}
        >
            {{ $tag->text }}
        </span>
    @endforeach
</span>
