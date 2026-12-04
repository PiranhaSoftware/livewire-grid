@if (\Piranha\Grid\Support\Flux::hasListbox())
    <flux:select
        @class([
            'pg-filters__multiselect-filter',
            $renderThemeClass('filters.multiselect-filter'),
        ])
        multiple
        placeholder="{{ $filter->label }}"
        size="sm"
        variant="listbox"
        wire:model.live="{{ $filterValueKey($column, $i) }}"
    >
        @foreach ($filter->options as $value => $label)
            <flux:select.option value="{{ $value }}">{{ $label }}</flux:select.option>
        @endforeach
    </flux:select>
@else
    @php
        $valueKey = $filterValueKey($column, $i);
    @endphp

    <div
        @class([
            'pg-filters__multiselect-filter',
            $renderThemeClass('filters.multiselect-filter', 'w-full'),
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
                const select = this.$el.querySelector('select');
        
                if (this.ts || !select?.isConnected) {
                    return;
                }
        
                select.removeAttribute('class');
        
                this.ts = new window.TomSelect(select, {
                    placeholder: @js($filter->label),
                    plugins: ['remove_button'],
                    maxOptions: null,
                });
        
                this.fixed = this.$el.closest('dialog') !== null;
        
                const popover = this.fixed && typeof this.ts.dropdown.showPopover === 'function';
        
                if (popover) {
                    this.ts.dropdown.setAttribute('popover', 'manual');
                }
        
                this.place = () => {
                    if (!this.fixed || !this.ts?.isOpen) {
                        return;
                    }
        
                    const dropdown = this.ts.dropdown;
                    const rect = this.ts.wrapper.getBoundingClientRect();
        
                    Object.assign(dropdown.style, {
                        position: 'fixed',
                        inset: 'auto',
                        margin: '0',
                        padding: '0',
                        top: '0px',
                        left: '0px',
                        width: rect.width + 'px',
                    });
        
                    const origin = dropdown.getBoundingClientRect();
                    const gap = 4;
        
                    dropdown.style.top = rect.bottom + gap - origin.top + 'px';
                    dropdown.style.left = rect.left - origin.left + 'px';
                };
        
                this.ts.on('dropdown_open', () => {
                    if (popover && !this.ts.dropdown.matches(':popover-open')) {
                        this.ts.dropdown.showPopover();
                    }
        
                    this.place();
                });
        
                this.ts.on('dropdown_close', () => {
                    if (popover && this.ts.dropdown.matches(':popover-open')) {
                        this.ts.dropdown.hidePopover();
                    }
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
        <flux:select
            class="h-auto!"
            aria-label="{{ $filter->label }}"
            multiple
            size="sm"
            wire:model.live="{{ $valueKey }}"
        >
            @foreach ($filter->options as $value => $label)
                <flux:select.option value="{{ $value }}">{{ $label }}</flux:select.option>
            @endforeach
        </flux:select>
    </div>
@endif

{{ $renderFilterErrors($column, $i) }}
