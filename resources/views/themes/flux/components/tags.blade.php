<span @class([
    'pg-components__tags',
    $renderThemeClass(
        'components.tags',
        '-m-0.5 inline-flex flex-wrap items-center'),
])>
    @foreach ($tags as $tag)
        @php
            // fallback color based the style property used by other themes
            $color = match ($tag->style ?? null) {
                'danger' => 'red',
                'warning' => 'amber',
                'success' => 'green',
                'info' => 'blue',
                'neutral' => 'zinc',
                'ghost' => 'zinc',
                'primary' => 'indigo',
                'secondary' => 'violet',
                'accent' => 'pink',
                false => null, // no style
                default => null,
            };

            $tag->color ??= $color;

            $size = match ($tag->size ?? null) {
                false => null, // no size
                default => $tag->size ?? 'sm',
            };

            $tag->size ??= $size;

            $attributes = $getAttributeBag($tag, ['text', 'style', 'class']);
        @endphp
        <flux:badge
            @class([
                'pg-components__tags__tag',
                $renderThemeClass('components.tags.tag', 'm-0.5'),
                $tag->class ?? null,
            ])
            {{ $attributes }}
        >{{ $tag->text }}</flux:badge>
    @endforeach
</span>
