---
title: Configure PiranhaGrid
description: Configure your PiranhaGrid columns, filters, sorting, and more.
---

# `configure()` PiranhaGrid

## Fluent Configuration

PiranhaGrid is configured using a fluent interface. The `configure()` method is
where you define the columns, filters, sorting, and other options for your grid.

The following example configures a grid to show a basic user list. It opts in to
the following features:

- An actions column with a custom component.
- A simple filter row, with filters configured for each column.
- Single column sorting, defaulting to the joined column in descending order.
- A toolbar to host the filter row controls.

In addition, this grid is configured to use the `daisyui` theme, with DaisyUI's
`retro` theme applied.

```php
<?php

declare(strict_types=1);

namespace App\Livewire;

use App\Models\Role;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;
use Piranha\Grid\Livewire\Component; // [!code focus]
use Piranha\Grid\Livewire\Concerns\Features\HasActions; // [!code focus]
use Piranha\Grid\Livewire\Concerns\Features\HasFiltering; // [!code focus]
use Piranha\Grid\Livewire\Concerns\Features\HasSorting; // [!code focus]
use Piranha\Grid\Livewire\Concerns\Features\HasToolbar; // [!code focus]

use function __;
use function array_map;

final class UsersGrid extends Component // [!code focus]
{
    use HasActions; // [!code focus]
    use HasFiltering; // [!code focus]
    use HasSorting; // [!code focus]
    use HasToolbar; // [!code focus]

    protected function configure(): void // [!code focus]
    {
        $this // [!code focus]
            ->useTheme('daisyui') // global theme override [!code focus]
            ->withAttribute('data-theme', 'retro') // daisyui theme override [!code focus]
            ->defaultSort('joined', 'desc'); // [!code focus]

        $this->column('id', '#')->sortable(); // [!code focus]

        $this // [!code focus]
            ->column('name', __('Name')) // [!code focus]
            ->sortable() // [!code focus]
            ->filter(); // [!code focus]

        $this // [!code focus]
            ->column('email', __('Email'), type: 'email') // [!code focus]
            ->sortable() // [!code focus]
            ->filter(); // [!code focus]

        $this // [!code focus]
            ->column('roles.name', __('Roles'), type: 'tags') // [!code focus]
            ->transform(static fn (array $roles): array => array_map( // [!code focus]
                static fn (string $role): array => [ // [!code focus]
                    'text' => Str::headline($role), // [!code focus]
                    'style' => match ($role) { // [!code focus]
                        'admin' => 'primary', // [!code focus]
                        'editor' => 'secondary', // [!code focus]
                        default => 'ghost', // [!code focus]
                    }, // [!code focus]
                    'size' => 'sm', // [!code focus]
                ], // [!code focus]
                $roles, // [!code focus]
            )) // [!code focus]
            ->filter(type: 'multiselect') // [!code focus]
            ->options([ // [!code focus]
                'admin' => __('Admin'), // [!code focus]
                'editor' => __('Editor'), // [!code focus]
                'author' => __('Author'), // [!code focus]
            ]); // [!code focus]

        $this // [!code focus]
            ->column('joined', __('Joined'), type: 'datetime') // [!code focus]
            ->sortable() // [!code focus]
            ->filter(type: 'date') // [!code focus]
            ->params(['max' => 'today']); // dates after today can't be selected [!code focus]

        $this // [!code focus]
            ->actionsColumn() // [!code focus]
            ->actionsComponent('users-grid.actions'); // [!code focus]
    }

    protected function dataset(): LengthAwarePaginator
    {
        $query = User::query()
            |> $this->applyEagerLoads(...)
            |> $this->applyQueryFilters(...)
            |> $this->applyOrderBy(...);

        return $query->paginate();
    }
}
```
