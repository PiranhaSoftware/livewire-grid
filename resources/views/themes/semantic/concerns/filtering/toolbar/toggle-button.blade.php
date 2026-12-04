<button
    @class([
        'pg-filtering__toggle-filters',
        $renderThemeClass('filtering.toggle-filters'),
    ])
    x-on:click="$dispatch('toggle-filters')"
>
    <svg
        class="pg-filter-icon"
        aria-hidden="true"
        :class="{ active: showFilters }"
        xmlns="http://www.w3.org/2000/svg"
        viewBox="0 0 24 24"
        width="16"
        height="16"
    >
        <path
            fill="none"
            stroke="currentColor"
            stroke-linecap="round"
            stroke-width="2"
            d="M18.796 4H5.204a1 1 0 0 0-.753 1.659l5.302 6.058a1 1 0 0 1 .247.659v4.874a.5.5 0 0 0 .2.4l3 2.25a.5.5 0 0 0 .8-.4v-7.124a1 1 0 0 1 .247-.659l5.302-6.059c.566-.646.106-1.658-.753-1.658Z"
        />
    </svg>
    <span>{{ __('Toggle Filter Row') }}</span>
</button>
