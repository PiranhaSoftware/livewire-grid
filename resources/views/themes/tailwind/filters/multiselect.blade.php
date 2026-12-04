@php
    $valueKey = $filterValueKey($column, $i);

    $baseClasses =
        'bg-grid-100 border-grid-300 focus:ring-grid-primary focus:border-grid-primary block w-full max-w-xs rounded border px-2.5 py-1.5 text-sm focus:outline-none';
@endphp

<div
    @class([
        'pg-filters__multiselect-filter',
        $renderThemeClass('filters.multiselect-filter', 'w-full max-w-xs'),
    ])
    wire:ignore
    wire:key="pg-multiselect-{{ md5($valueKey . json_encode($filter->options)) }}"
    x-data="{
        ts: null,
        reposition: null,
        init() {
            if (typeof window.TomSelect === 'function') {
                this.$nextTick(() => this.mount());
    
                return;
            }
    
            window.addEventListener('load', () => typeof window.TomSelect === 'function' && this.mount(), { once: true });
        },
        mount() {
            if (this.ts || !this.$refs.select.isConnected) {
                return;
            }
    
            this.$refs.select.classList.remove(...@js(explode(' ', $baseClasses)));
    
            // prevent modal scrolling by rendering the dropdown outside of it
            const inModal = this.$el.closest('dialog, [role=dialog], .modal') !== null;
    
            this.ts = new window.TomSelect(this.$refs.select, {
                placeholder: @js($filter->label),
                plugins: ['remove_button'],
                maxOptions: null,
                ...(inModal ? { dropdownParent: 'body' } : {}),
            });
    
            if (inModal) {
                // if the theme was set per grid, we need to reapply it to the dropdown
                const theme = this.$el.closest('[data-theme]')?.getAttribute('data-theme');
    
                if (theme) {
                    this.ts.dropdown.setAttribute('data-theme', theme);
                }
    
                // the modal closes on a click outside of it, and the dropdown is outside of it
                this.ts.dropdown.addEventListener('click', (event) => event.stopPropagation());
    
                this.reposition = () => this.ts?.isOpen && this.ts.positionDropdown();
    
                window.addEventListener('scroll', this.reposition, true);
            }
    
            this.$wire.$watch(@js($valueKey), (value) => this.ts?.setValue(value ?? [], true));
        },
        destroy() {
            if (this.reposition) {
                window.removeEventListener('scroll', this.reposition, true);
            }
    
            this.ts?.destroy();
        },
    }"
>
    <select
        aria-label="{{ $filter->label }}"
        @class([
            'pg-filters__multiselect-filter__select',
            $renderThemeClass('filters.multiselect-filter', $baseClasses),
        ])
        multiple
        wire:model.live="{{ $valueKey }}"
        x-ref="select"
    >
        @foreach ($filter->options as $value => $label)
            <option value="{{ $value }}">{{ $label }}</option>
        @endforeach
    </select>
</div>

{{ $renderFilterErrors($column, $i) }}
