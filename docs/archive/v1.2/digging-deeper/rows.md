---
title: Grid Rows
description: Grid rows are the data that is displayed in a PiranhaGrid.
---

# Grid Rows

Grid rows are the data that is displayed in a PiranhaGrid. Each row is an
object, model, or array that represents a single record in the grid.

## Row Keys

By default the row key is read from `id`. Use `rowKey()` in `configure()` to
change it:

```php
$this->rowKey('uuid');
```

## How Data is Read

### Eloquent Models

Eloquent models are read from `toArray()` by default. This design choice means
that hidden attributes are not included.

If you need to customise the array, but don't want to change the model's
`toArray()` method for other consumers, you can implement
`Piranha\Grid\Contracts\GridArrayable` and return a custom array from
`toGridArray()`:

```php
use Piranha\Grid\Contracts\GridArrayable;

final class User extends Model implements GridArrayable
{
    public function toGridArray(): array
    {
        return [
            ...$this->only(['id', 'name', 'email']),
            'roles' => $this->roles->pluck('name')->all(),
        ];
    }
}
```

### Other Objects & Arrays

The `GridArrayable` contract is also supported on other objects.

Without it, objects and arrays are read as they are. If you need to transform
them, you can use `transform()` on the column:

```php
$this
    ->column('id', 'ID')
    ->transform(fn ($value) => '#' . $value);
```

See [Column Transformations](columns.md#transformations) for more information.
