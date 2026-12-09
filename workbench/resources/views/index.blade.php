@php
    $theme = config('piranha-grid.theme');
@endphp

<!doctype html>
<html
    lang="en"
    @if (request()->filled('mode')) data-theme="{{ request('mode') }}" data-bs-theme="{{ request('mode') }}" @endif
>

<head>
    <meta charset="utf-8" />
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1"
    />
    <title>PiranhaGrid demo - {{ $theme }}</title>

    @includeIf('demo::themes.' . $theme)

    @livewireStyles
</head>

<body class="min-h-screen p-6">
    <main class="mx-auto max-w-[96rem] space-y-12">
        <header class="space-y-2">
            <h1 class="text-2xl font-bold">PiranhaGrid demo</h1>
            <p>
                Previewing theme: <strong>{{ $theme }}</strong> (stacked over <em>semantic</em>). Change it with
                <code>PIRANHA_THEME=name composer serve</code>. Append <code>?mode=dark</code> to set a
                <code>data-theme</code>. Toasts for validation errors are
                <strong>{{ config('piranha-grid.toast_errors') ? 'on' : 'off' }}</strong> (turn off with
                <code>PIRANHA_TOASTS=false composer serve</code>; enter an over-long search to see one).
            </p>
            <nav class="flex flex-wrap gap-4 underline">
                <a href="#filtering">Filtering</a>
                <a href="#advanced">Advanced filtering</a>
                <a href="#database">Database</a>
                <a href="#empty">No records</a>
                <a href="#bare">Bare</a>
            </nav>
        </header>

        <section
            class="space-y-2"
            id="filtering"
        >
            <h2 class="text-xl font-semibold">Toolbar, search, filter row, sorting, actions, pagination</h2>
            <p class="text-sm">
                Every column type: text, email, tags, link, view, datetime (plain, date, day-date, diff), actions,
                and the empty-value placeholder (Notes).
            </p>
            @livewire(\Workbench\App\Livewire\FilteringGrid::class)
        </section>

        <section
            class="space-y-2"
            id="advanced"
        >
            <h2 class="text-xl font-semibold">Advanced filtering, multi-column sorting</h2>
            <p class="text-sm">Use the filter button in a column header to open its modal.</p>
            @livewire(\Workbench\App\Livewire\AdvancedFilteringGrid::class)
        </section>

        <section
            class="space-y-2"
            id="database"
        >
            <h2 class="text-xl font-semibold">Database (SQLite), advanced filtering, search, sorting</h2>
            <p class="text-sm">
                The same grid, but every filter, the search and the sorting run in an Eloquent query. The Roles filter
                uses <code>using()</code> to look inside a JSON column.
            </p>
            @livewire(\Workbench\App\Livewire\DatabaseGrid::class)
        </section>

        <section
            class="space-y-2"
            id="empty"
        >
            <h2 class="text-xl font-semibold">No records</h2>
            @livewire(\Workbench\App\Livewire\EmptyGrid::class)
        </section>

        <section
            class="space-y-2"
            id="bare"
        >
            <h2 class="text-xl font-semibold">Bare grid (no concerns)</h2>
            @livewire(\Workbench\App\Livewire\BareGrid::class)
        </section>

        <section
            class="space-y-2"
            id="bare"
        >
            <h2 class="text-xl font-semibold">Unpaginated grid (no concerns)</h2>
            @livewire(\Workbench\App\Livewire\UnpaginatedGrid::class)
        </section>
    </main>

    @livewireScripts

    @if (config('piranha-grid.toast_errors'))
        <x-piranha-toast::toaster />
    @endif

    @if ($theme === 'flux')
        @fluxScripts
    @endif

    @if ($theme === 'flowbite')
        <script src="https://cdn.jsdelivr.net/npm/flowbite@4.0.1/dist/flowbite.min.js"></script>
    @endif
</body>

</html>
