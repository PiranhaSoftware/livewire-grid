@php
    $valueKey = $filterValueKey($column, $i);
@endphp

<div
    @class([
        'pg-filters__multiselect-filter',
        $renderThemeClass('filters.multiselect-filter'),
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
    
            // prevent modal scrolling by rendering the dropdown outside of it
            const inModal = this.$el.closest('dialog, [role=dialog], .modal') !== null;
    
            this.ts = new window.TomSelect(this.$refs.select, {
                placeholder: @js($filter->label),
                plugins: ['remove_button'],
                maxOptions: null,
                ...(inModal ? { dropdownParent: 'body' } : {}),
            });
    
            if (inModal) {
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
            $renderThemeClass('filters.multiselect-filter.select'),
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
