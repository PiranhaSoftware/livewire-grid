<style {{ $nonce ?? null ? 'nonce="' . $nonce . '"' : '' }}>
    .ts-wrapper.form-control {
        display: flex;
        height: auto;
        min-height: 2rem;
        padding: 0;
    }

    .ts-wrapper.form-control.focus,
    .ts-wrapper.form-control.dropdown-active {
        border-color: AccentColor;
        outline: 0.25rem solid color-mix(in srgb, AccentColor 25%, transparent);
    }

    .ts-wrapper.form-control .ts-control,
    .ts-wrapper.form-control.multi.has-items .ts-control {
        width: 100%;
        min-height: inherit;
        padding: 0.125rem 0.5rem;
        background: transparent;
        color: inherit;
        border: 0;
        box-shadow: none;
        font-size: inherit;
    }

    .ts-control input {
        color: inherit;
        font-size: inherit;
    }

    .ts-control input::placeholder {
        color: color-mix(in srgb, currentColor 55%, transparent);
    }

    .ts-wrapper.multi .ts-control>div {
        margin: 0.125rem 0.25rem 0.125rem 0;
        padding: 0 0.5rem;
        background-color: color-mix(in srgb, currentColor 12%, transparent);
        color: inherit;
        border: 1px solid color-mix(in srgb, currentColor 20%, transparent);
        border-radius: 0.25rem;
        font-size: 0.8125rem;
        line-height: 1.5rem;
    }

    .ts-wrapper.multi .ts-control>div.active {
        background-color: color-mix(in srgb, currentColor 25%, transparent);
        color: inherit;
    }

    .ts-wrapper.plugin-remove_button .item .remove {
        margin-left: 0.25rem;
        padding: 0 0.25rem;
        color: inherit;
        border-radius: 0 0.25rem 0.25rem 0;
    }

    .ts-wrapper.plugin-remove_button .item .remove:not(.rtl) {
        border-left: 1px solid color-mix(in srgb, currentColor 25%, transparent);
    }

    .ts-wrapper.plugin-remove_button .item .remove.rtl {
        border-right: 1px solid color-mix(in srgb, currentColor 25%, transparent);
    }

    .ts-wrapper.plugin-remove_button .item .remove:hover {
        background-color: color-mix(in srgb, currentColor 15%, transparent);
    }

    .ts-dropdown,
    .ts-dropdown.form-control {
        margin-top: 0.25rem;
        background-color: Canvas;
        color: CanvasText;
        border: 1px solid color-mix(in srgb, currentColor 20%, transparent);
        border-radius: 0.375rem;
        box-shadow: 0 0.25rem 0.75rem color-mix(in srgb, currentColor 15%, transparent);
        font-size: 0.875rem;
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
        background-color: color-mix(in srgb, currentColor 12%, transparent);
        color: inherit;
    }

    .ts-dropdown .no-results,
    .ts-dropdown .optgroup-header {
        color: color-mix(in srgb, currentColor 55%, transparent);
        background-color: transparent;
    }
</style>
