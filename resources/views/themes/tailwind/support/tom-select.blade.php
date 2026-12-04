<style {{ $nonce ?? null ? 'nonce="' . $nonce . '"' : '' }}>
    .ts-wrapper {
        width: 100%;
        font-size: 0.875rem;
    }

    .ts-wrapper .ts-control,
    .ts-wrapper.multi .ts-control,
    .ts-wrapper.multi.has-items .ts-control {
        min-height: 2.25rem;
        padding: 0.25rem 0.625rem;
        background-color: var(--color-grid-100);
        color: var(--color-grid-content);
        border: 1px solid var(--color-grid-300);
        border-radius: 0.25rem;
        box-shadow: none;
        font-size: inherit;
    }

    .ts-wrapper.focus .ts-control,
    .ts-wrapper.dropdown-active .ts-control {
        border-color: var(--color-grid-primary);
        outline: none;
        box-shadow: none;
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
        color: color-mix(in oklab, var(--color-grid-content) 50%, transparent);
    }

    .ts-wrapper.multi .ts-control>div {
        margin: 0.125rem 0.25rem 0.125rem 0;
        padding: 0 0.5rem;
        background-color: var(--color-grid-300);
        color: var(--color-grid-content);
        border: 1px solid transparent;
        border-radius: 0.25rem;
        font-size: 0.8125rem;
        line-height: 1.5rem;
    }

    .ts-wrapper.multi .ts-control>div.active {
        background-color: var(--color-grid-primary);
        color: var(--color-grid-primary-content);
    }

    .ts-wrapper.plugin-remove_button .item .remove {
        margin-left: 0.25rem;
        padding: 0 0.25rem;
        color: inherit;
        border-radius: 0 0.25rem 0.25rem 0;
    }

    .ts-wrapper.plugin-remove_button .item .remove:not(.rtl) {
        border-left: 1px solid color-mix(in oklab, currentColor 25%, transparent);
    }

    .ts-wrapper.plugin-remove_button .item .remove.rtl {
        border-right: 1px solid color-mix(in oklab, currentColor 25%, transparent);
    }

    .ts-wrapper.plugin-remove_button .item .remove:hover {
        background-color: color-mix(in oklab, currentColor 15%, transparent);
    }

    .ts-dropdown,
    .ts-dropdown.form-control {
        margin-top: 0.25rem;
        background-color: var(--color-grid-100);
        color: var(--color-grid-content);
        border: 1px solid var(--color-grid-300);
        border-radius: 0.25rem;
        box-shadow: 0 4px 12px color-mix(in oklab, var(--color-grid-content) 15%, transparent);
        font-size: 0.875rem;
        /* above the modal, which is z-50 */
        z-index: 1000;
        overflow: hidden;
    }

    .ts-dropdown .option,
    .ts-dropdown .no-results,
    .ts-dropdown .create {
        font-size: 0.8125rem;
        padding: 0.375rem 0.75rem;
    }

    .ts-dropdown .active {
        background-color: var(--color-grid-300);
        color: var(--color-grid-content);
    }

    .ts-dropdown .no-results,
    .ts-dropdown .optgroup-header {
        color: color-mix(in oklab, var(--color-grid-content) 50%, transparent);
        background-color: transparent;
    }
</style>
