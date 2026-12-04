<script src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.min.js"></script>
<link
    href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css"
    rel="stylesheet"
>

<link
    type="text/css"
    href="https://cdn.jsdelivr.net/npm/tom-select@2.7.0/dist/css/tom-select.css"
    rel="stylesheet"
>
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.7.0/dist/js/tom-select.complete.min.js"></script>

@includeIf('piranha-grid.theme::support.tom-select')

<style>
    /* Layout & Sizing */
    .min-h-screen {
        min-height: 100vh;
    }

    .max-w-\[96rem\] {
        max-width: 96rem;
    }

    .max-h-100 {
        max-height: 22rem;
    }

    .mx-auto {
        margin-inline: auto;
    }

    .p-6 {
        padding: 1.5rem;
    }

    /* Flexbox & Gap */
    .flex {
        display: flex;
    }

    .flex-wrap {
        flex-wrap: wrap;
    }

    .gap-4 {
        gap: 1rem;
    }

    /* Vertical Spacing */
    .space-y-2> :not(:last-child) {
        margin-block-end: 0.5rem;
    }

    .space-y-12> :not(:last-child) {
        margin-block-end: 3rem;
    }

    /* Typography */
    .text-sm {
        font-size: 0.875rem;
        line-height: 1.25rem;
    }

    .text-xl {
        font-size: 1.25rem;
        line-height: 1.75rem;
    }

    .text-2xl {
        font-size: 1.5rem;
        line-height: 2rem;
    }

    .font-semibold {
        font-weight: 600;
    }

    .font-bold {
        font-weight: 700;
    }

    .underline {
        text-decoration: underline;
    }
</style>

</style>
