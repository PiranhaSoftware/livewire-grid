<span @class([
    'pg-components__tags',
    $renderThemeClass(
        'components.tags',
        '-m-0.5 inline-flex flex-wrap items-center'),
])>
    @foreach ($tags as $tag)
        @php
            $style = match ($tag->style ?? null) {
                'danger' => 'bg-danger-soft text-fg-danger-strong',
                'warning' => 'bg-warning-soft text-fg-warning-strong',
                'success' => 'bg-success-soft text-fg-success-strong',
                'info' => 'bg-brand-soft text-fg-brand-strong',
                'neutral', 'quaternary' => 'bg-neutral-quaternary text-heading',
                'ghost', 'alternative' => 'bg-neutral-primary-soft text-heading',
                'primary', 'brand' => 'bg-brand-softer text-fg-brand-strong',
                'secondary', 'gray' => 'bg-neutral-secondary-medium text-heading',
                'accent', 'tertiary' => 'bg-neutral-tertiary-soft text-heading',
                false => '', // no style
                default => 'bg-dark text-white',
            };

            $size = match ($tag->size ?? null) {
                'sm' => 'text-xs px-1.5 py-0.5',
                'md' => 'text-sm px-1.5 py-0.5',
                'lg' => 'text-base px-2 py-1',
                false => '', // no size
                default => 'text-xs px-1.5 py-0.5',
            };
        @endphp
        <span
            @class([
                'pg-components__tags__tag',
                $renderThemeClass('components.tags.tag', 'font-medium rounded m-0.5'),
                $style,
                $size,
                $tag->class ?? null,
            ])
            {!! $generateAttributes($tag, ['text', 'style', 'color', 'size', 'class']) !!}
        >{{ $tag->text }}</span>
    @endforeach
</span>
