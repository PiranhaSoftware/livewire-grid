<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

<link
    type="text/css"
    href="https://cdn.jsdelivr.net/npm/tom-select@2.7.0/dist/css/tom-select.css"
    rel="stylesheet"
/>
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.7.0/dist/js/tom-select.complete.min.js"></script>

@includeIf('piranha-grid.theme::support.tom-select')

@fluxAppearance

@php
    $fluxCss = preg_replace(
        '/^\s*@source\s+[^;]+;\s*$/m',
        '',
        file_get_contents(\Orchestra\Testbench\package_path('vendor/livewire/flux/dist/flux.css')),
    );
@endphp

<style type="text/tailwindcss">
    {!! $fluxCss !!} @custom-variant dark (&:where(.dark, .dark *));

    :root {
        background-color: var(--color-zinc-50);
    }

    :root.dark {
        background-color: var(--color-zinc-900);
    }
</style>
