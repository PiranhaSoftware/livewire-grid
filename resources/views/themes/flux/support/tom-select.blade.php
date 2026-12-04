<style {{ $nonce ?? null ? 'nonce="' . $nonce . '"' : '' }}>
    .ts-wrapper {
        width: 100%;
        font-size: 0.875rem;
    }

    .ts-wrapper .ts-control,
    .ts-wrapper.multi .ts-control,
    .ts-wrapper.multi.has-items .ts-control {
        min-height: 2rem;
        padding: 0.125rem 0.75rem;
        background-color: #fff;
        color: var(--color-zinc-700, #3f3f46);
        border: 1px solid var(--color-zinc-200, #e4e4e7);
        border-bottom-color: color-mix(in oklab, var(--color-zinc-300, #d4d4d8) 80%, transparent);
        border-radius: 0.375rem;
        box-shadow: 0 1px 2px 0 rgb(0 0 0 / 0.05);
        font-size: inherit;
    }

    .dark .ts-wrapper .ts-control,
    .dark .ts-wrapper.multi .ts-control,
    .dark .ts-wrapper.multi.has-items .ts-control {
        background-color: rgb(255 255 255 / 0.1);
        color: var(--color-zinc-300, #d4d4d8);
        border-color: rgb(255 255 255 / 0.1);
    }

    .ts-wrapper.focus .ts-control,
    .ts-wrapper.dropdown-active .ts-control {
        outline: 2px solid var(--color-accent, #18181b);
        outline-offset: 2px;
        box-shadow: none;
    }

    .dark .ts-wrapper.focus .ts-control,
    .dark .ts-wrapper.dropdown-active .ts-control {
        outline-color: var(--color-accent, #fff);
    }

    .ts-wrapper.disabled .ts-control {
        opacity: 0.5;
        cursor: not-allowed;
    }

    .ts-control input {
        color: inherit;
        font-size: inherit;
    }

    .ts-control input::placeholder {
        color: var(--color-zinc-400, #a1a1aa);
    }

    .ts-wrapper.multi .ts-control>div {
        margin: 0.125rem 0.25rem 0.125rem 0;
        padding: 0 0.5rem;
        background-color: var(--color-zinc-100, #f4f4f5);
        color: var(--color-zinc-800, #27272a);
        border: 1px solid var(--color-zinc-200, #e4e4e7);
        border-radius: 0.25rem;
        font-size: 0.8125rem;
        line-height: 1.5rem;
    }

    .dark .ts-wrapper.multi .ts-control>div {
        background-color: var(--color-zinc-600, #52525c);
        color: var(--color-zinc-100, #f4f4f5);
        border-color: transparent;
    }

    .ts-wrapper.multi .ts-control>div.active {
        background-color: var(--color-zinc-200, #e4e4e7);
    }

    .dark .ts-wrapper.multi .ts-control>div.active {
        background-color: var(--color-zinc-500, #71717b);
    }

    .ts-wrapper.plugin-remove_button .item .remove {
        margin-left: 0.25rem;
        padding: 0 0.25rem;
        color: inherit;
        border-radius: 0 0.25rem 0.25rem 0;
    }

    .ts-wrapper.plugin-remove_button .item .remove:not(.rtl) {
        border-left: 1px solid color-mix(in oklab, currentColor 20%, transparent);
    }

    .ts-wrapper.plugin-remove_button .item .remove.rtl {
        border-right: 1px solid color-mix(in oklab, currentColor 20%, transparent);
    }

    .ts-wrapper.plugin-remove_button .item .remove:hover {
        background-color: color-mix(in oklab, currentColor 12%, transparent);
    }

    .ts-dropdown,
    .ts-dropdown.form-control {
        margin-top: 0.25rem;
        background-color: #fff;
        color: var(--color-zinc-700, #3f3f46);
        border: 1px solid var(--color-zinc-200, #e4e4e7);
        border-radius: 0.5rem;
        box-shadow: 0 4px 12px rgb(0 0 0 / 0.1);
        font-size: 0.875rem;
        z-index: 1000;
        overflow: hidden;
    }

    .dark .ts-dropdown,
    .dark .ts-dropdown.form-control {
        background-color: var(--color-zinc-700, #3f3f46);
        color: var(--color-zinc-200, #e4e4e7);
        border-color: var(--color-zinc-600, #52525c);
    }

    .ts-dropdown .option,
    .ts-dropdown .no-results,
    .ts-dropdown .create {
        font-size: 0.8125rem;
        padding: 0.375rem 0.75rem;
    }

    .ts-dropdown .active {
        background-color: var(--color-zinc-100, #f4f4f5);
        color: var(--color-zinc-800, #27272a);
    }

    .dark .ts-dropdown .active {
        background-color: var(--color-zinc-600, #52525c);
        color: #fff;
    }

    .ts-dropdown .no-results,
    .ts-dropdown .optgroup-header {
        color: var(--color-zinc-400, #a1a1aa);
        background-color: transparent;
    }
</style>
