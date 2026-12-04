@php
    $theme = config('piranha-grid.theme');
@endphp

@if ($theme === 'flux')
    <div class="flex gap-1">
        <flux:button size="sm">View</flux:button>
        <flux:button size="sm">Edit</flux:button>
        <flux:button
            size="sm"
            variant="danger"
        >Delete</flux:button>
    </div>
@elseif ($theme === 'bootstrap')
    <div class="d-flex gap-2">
        <button
            class="btn btn-sm"
            type="button"
        >
            View
        </button>
        <button
            class="btn btn-sm"
            type="button"
        >
            Edit
        </button>
        <button
            class="btn-solid theme-danger btn-sm"
            type="button"
        >
            Delete
        </button>
    </div>
@else
    <div class="flex gap-1">
        <button
            class="btn btn-sm"
            type="button"
        >
            View
        </button>
        <button
            class="btn btn-sm"
            type="button"
        >
            Edit
        </button>
        <button
            class="btn btn-error btn-sm"
            type="button"
        >
            Delete
        </button>
    </div>
@endif
