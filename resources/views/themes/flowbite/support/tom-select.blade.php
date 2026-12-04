<style {{ $nonce ?? null ? 'nonce="' . $nonce . '"' : '' }}>
    .ts-wrapper {
        width: 100%;
        font-size: 0.875rem;
    }

    .ts-wrapper .ts-control,
    .ts-wrapper.multi .ts-control,
    .ts-wrapper.multi.has-items .ts-control {
        min-height: 2.5rem;
        padding: 0.3125rem 0.75rem;
        background-color: var(--color-neutral-secondary-medium);
        color: var(--color-heading);
        border: 1px solid var(--color-default-medium);
        border-radius: var(--radius-base);
        box-shadow: 0 1px 2px 0 rgb(0 0 0 / 0.05);
        font-size: inherit;
    }

    .ts-wrapper.focus .ts-control,
    .ts-wrapper.dropdown-active .ts-control {
        border-color: var(--color-brand);
        outline: none;
        box-shadow: 0 0 0 1px var(--color-brand);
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
        color: var(--color-body);
    }

    .ts-wrapper.multi .ts-control>div {
        margin: 0.125rem 0.25rem 0.125rem 0;
        padding: 0 0.5rem;
        background-color: var(--color-neutral-tertiary);
        color: var(--color-heading);
        border: 1px solid var(--color-default-medium);
        border-radius: var(--radius-sm);
        font-size: 0.8125rem;
        line-height: 1.5rem;
    }

    .ts-wrapper.multi .ts-control>div.active {
        background-color: var(--color-brand);
        color: #fff;
        border-color: var(--color-brand);
    }

    .ts-wrapper.plugin-remove_button .item .remove {
        margin-left: 0.25rem;
        padding: 0 0.25rem;
        color: inherit;
        border-radius: 0 var(--radius-sm) var(--radius-sm) 0;
    }

    .ts-wrapper.plugin-remove_button .item .remove:not(.rtl) {
        border-left: 1px solid var(--color-default-medium);
    }

    .ts-wrapper.plugin-remove_button .item .remove.rtl {
        border-right: 1px solid var(--color-default-medium);
    }

    .ts-wrapper.plugin-remove_button .item .remove:hover {
        background-color: color-mix(in oklab, currentColor 15%, transparent);
    }

    .ts-dropdown,
    .ts-dropdown.form-control {
        margin-top: 0.25rem;
        background-color: var(--color-neutral-secondary-medium);
        color: var(--color-body);
        border: 1px solid var(--color-default-medium);
        border-radius: var(--radius-base);
        box-shadow: 0 4px 12px color-mix(in oklab, var(--color-heading) 15%, transparent);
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
        background-color: var(--color-neutral-tertiary);
        color: var(--color-heading);
    }

    .ts-dropdown .no-results,
    .ts-dropdown .optgroup-header {
        color: var(--color-body-subtle);
        background-color: transparent;
    }
</style>
