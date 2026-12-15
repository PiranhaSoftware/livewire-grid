---
title: Grid Toolbar
description:
  Add a toolbar to your PiranhaGrid with the `HasToolbar` trait, for search and
  filter controls.
---

# Grid Toolbar

The toolbar is an opt-in feature that renders above the table. It holds the
controls for search and filtering, and can be replaced with your own view. To
enable it, add the `HasToolbar` trait to your grid:

```php
<?php

declare(strict_types=1);

namespace App\Livewire;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Piranha\Grid\Livewire\Component;
use Piranha\Grid\Livewire\Concerns\Features\HasSearch;
use Piranha\Grid\Livewire\Concerns\Features\HasToolbar; // [!code focus]

final class UsersGrid extends Component
{
    use HasSearch;
    use HasToolbar; // [!code focus]

    protected function configure(): void
    {
        $this->column('name', 'Name');
    }

    protected function dataset(): LengthAwarePaginator
    {
        // ...
    }
}
```

The toolbar is required to show the search input, and is recommended for
filtering. Without it, the grid still works, but the user has no controls to
search, toggle the filter row, or reset the filters.

## Default Toolbar

The default toolbar is provided by your theme, and shows the controls for the
features the grid uses:

| Feature                | Control                                                                |
| ---------------------- | ---------------------------------------------------------------------- |
| `HasFiltering`         | A "Toggle Filter Row" button, and a "Reset Filters" button.            |
| `HasAdvancedFiltering` | A "Reset Filters" button. Filters are edited in a modal on the column. |
| `HasSearch`            | The search input.                                                      |

The "Reset Filters" button only appears when filters are applied.

The toolbar itself is hidden when the dataset is empty, unless a filter or
search is applied. This way, the user can always clear a filter or search that
matched nothing.

See [Filtering](filtering.md) and [Search](search.md) for more information.

## Custom Toolbars

To replace the toolbar, you'll need to provide a view or implement the
`renderToolbar()` method.

### Using a View

`toolbarComponent()` accepts a Blade view name:

```php
$this->toolbarComponent('users.toolbar');
```

The view receives the grid's view data, and runs inside your grid, so `wire:`
directives call methods on the grid itself:

```blade
{{-- resources/views/users/toolbar.blade.php --}}
<div class="flex items-center justify-between">
  <a href="{{ route("users.create") }}">New user</a>

  {!! $renderTheme("concerns.search.toolbar.form") !!}
</div>
```

The `$renderTheme()` helper renders a view belonging to your theme, or a theme
lower in the theme stack. This lets your toolbar reuse the theme's controls,
such as the search form and the filter buttons.

See [Themes](../themes/configure.md) for more information.

#### Extra Data

To pass extra data to the view, give `toolbarComponent()` a closure as the
second argument. It takes no arguments and returns an array:

```php
$this->toolbarComponent('users.toolbar', fn () => [
    'canCreate' => auth()->user()->can('create', User::class),
]);
```

### Using a Method

Alternatively, define a `renderToolbar()` method on your grid. It receives the
same data as the view, as an array, and must return a `string` or a `View`:

```php
protected function renderToolbar(array $data): View|string
{
    return view('users.toolbar', $data);
}
```

## Appearance

The default toolbar can be styled by overriding its theme classes:

```php
$this->themeClass('toolbar', classes: 'mb-2 flex items-center', replace: true);
```

Or by creating a custom theme to override it.

See [Themes](../themes/configure.md) for more information.

## Toolbar API

The following methods are available for configuring the toolbar:

| Method                                                | Visibility | Description                                                    |
| ----------------------------------------------------- | ---------- | -------------------------------------------------------------- |
| `toolbarComponent(string $component, ?Closure $data)` | protected  | Sets the Blade view for the toolbar, with optional extra data. |
| `renderToolbar(array $data)`                          | protected  | Optional. Renders the toolbar when no view is set.             |
| `hasToolbarComponent()`                               | protected  | Returns true if a toolbar view has been set.                   |
