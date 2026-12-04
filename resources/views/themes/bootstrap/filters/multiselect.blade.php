@php
    $valueKey = $filterValueKey($column, $i);
@endphp

<div
    @class([
        'pg-filters__multiselect-filter',
        $renderThemeClass('filters.multiselect-filter', 'w-100'),
    ])
    wire:ignore
    wire:key="pg-multiselect-{{ md5($valueKey . json_encode($filter->options)) }}"
    x-data="{
        ts: null,
        fixed: false,
        place: null,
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
    
            this.ts = new window.TomSelect(this.$refs.select, {
                placeholder: @js($filter->label),
                plugins: ['remove_button'],
                maxOptions: null,
            });
    
            this.fixed = this.$el.closest('dialog') !== null;
    
            this.place = () => {
                if (!this.fixed || !this.ts?.isOpen) {
                    return;
                }
    
                const rect = this.ts.wrapper.getBoundingClientRect();
    
                Object.assign(this.ts.dropdown.style, {
                    position: 'fixed',
                    top: rect.bottom + 'px',
                    left: rect.left + 'px',
                    width: rect.width + 'px',
                });
            };
    
            this.ts.on('dropdown_open', () => {
                const style = getComputedStyle(this.ts.wrapper);
    
                Object.assign(this.ts.dropdown.style, {
                    color: style.color,
                    borderColor: style.borderColor,
                    borderRadius: style.borderRadius,
                    ...(style.backgroundColor !== 'rgba(0, 0, 0, 0)' ? { backgroundColor: style.backgroundColor } : {}),
                });
    
                this.place();
            });
    
            window.addEventListener('scroll', this.place, true);
            window.addEventListener('resize', this.place);
    
            this.$wire.$watch(@js($valueKey), (value) => this.ts?.setValue(value ?? [], true));
        },
        destroy() {
            if (this.place) {
                window.removeEventListener('scroll', this.place, true);
                window.removeEventListener('resize', this.place);
            }
    
            this.ts?.destroy();
        },
    }"
>
    <select
        aria-label="{{ $filter->label }}"
        @class([
            'pg-filters__multiselect-filter__select',
            $renderThemeClass(
                'filters.multiselect-filter',
                'form-control form-control-sm'),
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
