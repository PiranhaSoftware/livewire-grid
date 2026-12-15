---
title: Custom Concerns
description:
  Add your own features to PiranhaGrid with a trait that plugs into the grid.
---

# Custom Concerns

PiranhaGrid's features, such as sorting, filtering, and search, are traits that
are added to your grid, called _concerns_. You can write your own features in
the same way.

It's worth also checking out
[Configuring Themes](../themes/configure.md#view-data-and-helpers) to learn how
concerns deliver data to views. And [Security](../digging-deeper/security.md)
for security best practices when writing concerns.

## How Concerns Work

When the grid renders, it looks at every trait it uses. For a trait named
`HasExample` that has a method called `initHasExample()`, it calls the method,
which describes the concern by returning an array:

| Key          | Description                                                            |
| ------------ | ---------------------------------------------------------------------- |
| `name`       | The concern's name, for `$hasConcern()`. Defaults to the trait's name. |
| `provides`   | View data to add, as `variable => method`.                             |
| `validation` | Methods that return validation rules for the concern's state.          |

The `provides` methods are called when the view data is built, with the
`dataset` as their argument. Whatever they return is added to the view data, so
a method that returns a closure, for example, adds a helper.

The `validation` methods return Laravel validation rules, which are merged and
checked on every render. See
[Invalid State](../digging-deeper/security.md#invalid-state).

`$hasConcern('example')` allows themes to adapt to the feature.

A concern is otherwise an ordinary Livewire trait.

## Example Concern

This example concern lets the user switch between compact and comfortable rows:

```php
<?php

declare(strict_types=1);

namespace App\Livewire\Concerns;

trait HasDensity
{
    public string $density = 'comfortable';

    public function toggleDensity(): void
    {
        $this->density = $this->density === 'compact' ? 'comfortable' : 'compact';
    }

    final protected function getDensityRules(): array
    {
        return ['density' => ['required', 'in:compact,comfortable']];
    }

    final protected function getDensity(): string
    {
        return $this->density;
    }

    final protected function initHasDensity(): array
    {
        return [
            'name' => 'density',
            'provides' => ['density' => 'getDensity'],
            'validation' => ['getDensityRules'],
        ];
    }
}
```

Add it to a grid like any other trait:

```php
final class UsersGrid extends Component
{
    use HasDensity; // [!code focus]

    // ...
}
```

Then use what it provides in a view, such as a
[custom toolbar](../digging-deeper/toolbar.md):

```blade
@if ($hasConcern("density"))
  <button wire:click="toggleDensity">
    {{ $density === "compact" ? __("Comfortable Rows") : __("Compact Rows") }}
  </button>
@endif
```

Because `density` has validation rules, a value other than `compact` or
`comfortable` that is sent from the browser is rejected with a `422`.

## Requiring Other Concerns

If your concern depends on another, best practice is to check for it in the
`boot` hook:

```php
public function bootHasDensity(): void
{
    if (!in_array(HasToolbar::class, class_uses_recursive(static::class), strict: true)) {
        throw new LogicException(static::class . ' must use HasToolbar to use HasDensity.');
    }
}
```

## Showing Errors to the User

By default, any validation error in a concern's state is treated as invalid grid
state, and is rejected with a `422`. This default assumes that invalid state
generally comes from tampering. See
[Invalid State](../digging-deeper/security.md#invalid-state) for more
information.

For state that a user can get wrong legitimately, such as a search query or
filter value, use the `ValidatesGridState` trait in your concern. It makes
errors for certain properites recoverable. It also validates the concern's
properties as soon as they change.

Choose which errors are recoverable with `setRecoverableCallback()`, which takes
a closure that receives the rule's key and returns true for recoverable errors.

```php
use Piranha\Grid\Livewire\Concerns\Foundation\ValidatesGridState;

trait HasNotes
{
    use ValidatesGridState;

    public string $notes = '';

    public function bootHasNotes(): void
    {
        $this->setRecoverableCallback(static fn (string $key): bool => $key === 'notes');
    }

    // ...
}
```

## Keeping State Safe

A few rules keep a concern secure:

- Public properties and methods can be used from the browser. Use `#[Locked]`
  for properties the browser must not change, and validate the rest with the
  concern's `validation` methods.
- The grid's `configure()` runs on every request, so state that your grid sets
  there should be stored in `private` properties rather than public ones.
- Authorise anything a public method does. See
  [Security](../digging-deeper/security.md).
