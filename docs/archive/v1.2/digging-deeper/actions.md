---
title: Grid Actions
description:
  Add per-row actions to your PiranhaGrid with the `HasActions` trait.
---

# Grid Actions

Actions are an opt-in feature for adding per-row buttons and links, such as
"Edit" or "Delete". To enable them, add the `HasActions` trait to your grid, and
configure the actions column:

```php
<?php

declare(strict_types=1);

namespace App\Livewire;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Piranha\Grid\Livewire\Component;
use Piranha\Grid\Livewire\Concerns\Features\HasActions; // [!code focus]

final class UsersGrid extends Component
{
    use HasActions; // [!code focus]

    protected function configure(): void
    {
        $this->column('name', 'Name');

        $this->actionsColumn(); // [!code focus]
    }

    protected function dataset(): LengthAwarePaginator
    {
        return User::query()->paginate(25);
    }
}
```

Columns are rendered in the order they are defined, so call `actionsColumn()`
last to place the actions at the end of each row.

## The Actions Column

`actionsColumn()` adds a column named `__actions` with the `actions` column
type. It always renders, even when it has no value (see
[Empty Values](../digging-deeper/columns.md#empty-values)), and returns a
`Column` for chaining:

```php
$this->actionsColumn()->class('w-32');
```

The column's heading is "Actions". Themes render it visually hidden, but
assistive technology can still read it. You can change it by passing your own
label:

```php
$this->actionsColumn($this->label('Manage'));
```

See [Labels](columns.md#labels) for more information.

If you'd prefer to make it visible, you override the theme class:

```php
$this->themeClass('labels.actions', classes: '', replace: true);
```

See [Themes](../themes/configure.md) for more information.

## Rendering Actions

To render actions, you'll need to provide a view or implement the
`renderActions()` method.

### Using a View

`actionsComponent()` accepts a Blade view name:

```php
$this->actionsComponent('users.actions');
```

The view receives the `$row` and the `$column`, along with the rest of the
grid's view data:

```blade
{{-- resources/views/users/actions.blade.php --}}
<a href="{{ route("users.edit", $row) }}">Edit</a>

<button wire:click="delete({{ $row->id }})" wire:confirm="Are you sure?">
  Delete
</button>
```

As the view is rendered inside your grid, `wire:` directives call methods on the
grid itself.

#### Extra Data

To pass extra data to the view, give `actionsComponent()` a closure as the
second argument. It receives the `$row` and the `$column`, and returns an array:

```php
$this->actionsComponent('users.actions', fn (User $row, Column $column) => [
    'canEdit' => $row->isEditable(),
]);
```

### Using a Method

Alternatively, define a `renderActions()` method on your grid. It receives the
same data as the view, as an array, and must return a `string` or a `View`:

```php
protected function renderActions(array $data): View|string
{
    return view('users.actions', $data);
}
```

## Security

Public methods on a Livewire component can be called from the browser with any
arguments, so a method like `delete($id)` must authorise the action.

```php
public function delete(int $id): void
{
    $user = User::findOrFail($id);

    $this->authorize('delete', $user);

    $user->delete();
}
```

See the
[Livewire documentation](https://livewire.laravel.com/docs/security#authorizing-action-parameters)
for more information.

## Actions API

The following methods are available for adding actions to the grid:

| Method                                                | Visibility | Description                                                            |
| ----------------------------------------------------- | ---------- | ---------------------------------------------------------------------- |
| `actionsColumn(?Label $label)`                        | public     | Adds the actions column, and returns the `Column`.                     |
| `actionsComponent(string $component, ?Closure $data)` | protected  | Sets the Blade view for the actions, with optional extra data per row. |
| `renderActions(array $data)`                          | protected  | Optional. Renders the actions for a row when no view is set.           |
| `hasActionsComponent()`                               | protected  | Returns true if an actions view has been set.                          |
