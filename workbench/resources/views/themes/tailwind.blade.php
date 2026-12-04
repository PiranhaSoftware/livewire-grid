<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

<link
    type="text/css"
    href="https://cdn.jsdelivr.net/npm/tom-select@2.7.0/dist/css/tom-select.css"
    rel="stylesheet"
/>
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.7.0/dist/js/tom-select.complete.min.js"></script>

@includeIf('piranha-grid.theme::support.tom-select')

<style type="text/tailwindcss">
    @custom-variant dark (&:where([data-theme=dark], [data-theme=dark] *));

    :root {
        color-scheme: light dark;
        background-color: var(--color-grid-100);
    }

    :root[data-theme="light"] {
        color-scheme: light;
    }

    :root[data-theme="dark"] {
        color-scheme: dark;
    }

    @theme {
        --color-grid-100: light-dark(oklch(98% 0.003 247.858), oklch(12% 0.042 264.695));
        --color-grid-200: light-dark(oklch(96% 0.007 247.896), oklch(20% 0.042 265.755));
        --color-grid-300: light-dark(oklch(92% 0.013 255.508), oklch(27% 0.041 260.031));
        --color-grid-content: light-dark(oklch(20% 0.042 265.755), oklch(96% 0.007 247.896));
        --color-grid-primary: oklch(45% 0.24 277.023);
        --color-grid-primary-content: oklch(93% 0.034 272.788);
        --color-grid-secondary: oklch(51% 0.253 323.949);
        --color-grid-secondary-content: oklch(95% 0.037 318.852);
        --color-grid-accent: oklch(52% 0.223 3.958);
        --color-grid-accent-content: oklch(94% 0.028 342.258);
        --color-grid-neutral: oklch(37% 0.044 257.287);
        --color-grid-neutral-content: oklch(96% 0.007 247.896);
    }

    /* utilities for demo components that are not part of the grid theme */
    @layer components {
        .btn {
            @apply bg-grid-300 hover:bg-grid-primary focus:ring-grid-primary text-grid-content hover:text-grid-primary-content cursor-pointer rounded border border-transparent px-3 py-2 text-xs transition-colors focus:outline-none focus:ring-2;
        }

        .btn-error {
            @apply bg-red-300 hover:bg-red-500 focus:ring-red-500 text-red-900 hover:text-red-100 cursor-pointer rounded border border-transparent px-3 py-2 text-xs transition-colors focus:outline-none focus:ring-2;
        }

        .progress {
            @apply bg-grid-300 rounded-full h-2.5 w-full;
        }

        .progress::-webkit-progress-bar,
        .progress::-webkit-progress-value,
        .progress::-moz-progress-bar {
            @apply bg-grid-primary rounded-full;
        }
    }
</style>
