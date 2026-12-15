---
title: Security
description:
  How PiranhaGrid validates grid state, and how to work safely with Livewire's
  public properties.
---

# Security

PiranhaGrid is a Livewire component, so you should apply the same security
principles you would to any other Livewire component.

## Invalid State

Sorting, filtering, and search state is validated on every render, before your
`dataset()` is called. How the grid responds depends on what is invalid:

| Invalid state                                                              | Response                                                              |
| -------------------------------------------------------------------------- | --------------------------------------------------------------------- |
| A search query that is too long, or a filter _value_ that fails its rules. | The error is shown to the user, and the value is ignored by the grid. |
| Anything else, such as an unknown operator, column, or sort direction.     | The request is rejected with a `422` response.                        |

In the first case `getSearch()` returns `null`, and `getFilters()` leaves the
erroneous filter out, so your dataset never sees an invalid value. This is why
you should always read the state through the documented methods.

In the second case the state could only have been produced by tampering, so the
request is rejected with a `422` and a message beginning `Invalid grid state:`
rather than a validation error for the user to fix.

When the state changes, it is validated immediately, rather than waiting for the
next render, and the grid returns to the first page.

## Use the Documented API

Grids expose their state in public properties, such as `$filters`, `$modes`,
`$sorts`, and `$query`.

Prefer the documented API instead:

| Instead of reading... | Use...                                        |
| --------------------- | --------------------------------------------- |
| `$this->filters`      | `getFilters()`, see [Filtering](filtering.md) |
| `$this->query`        | `getSearch()`, see [Search](search.md)        |
| `$this->sorts`        | `getSorts()`, see [Sorting](sorting.md)       |

The documented methods normalise values, apply minimum lengths, and skip invalid
state. The raw properties do none of that, and their shape may change between
versions.

Likewise, change state with the documented methods, such as `defaultFilter()`,
`addFilter()`, `sortBy()`, and `resetSearch()`, rather than assigning to the
properties.

## Working with Public Properties

If you do need to read or change the public properties directly, validate them
before you trust them. Validation runs automatically on render, but not before
your own methods, such as an export or a bulk action:

```php
public function export(): StreamedResponse
{
    $this->validateDatatable(); // [!code focus]

    $filters = $this->getFilters();

    // ...
}
```

`validateDatatable()` rejects invalid state with a `422`, as it does on render.

If you'd rather handle the errors yourself, `checkDatatable()` returns the
errors as a `MessageBag`, without rejecting the request or changing the grid's
own errors:

```php
$errors = $this->checkDatatable();

if ($errors->isNotEmpty()) {
    // ...
}
```

After changing a public property in your own code, validate again before using
the state. For example, after assigning to `$filters`, call
`validateDatatable()` before `getFilters()`.

## Livewire Security

A PiranhaGrid has the same attack surface as any other Livewire component. In
particular:

- Public methods can be called from the browser with any arguments, so they must
  authorise the action themselves, as in [Actions](actions.md#security).
- Public properties can be changed from the browser, unless they are
  [locked](https://livewire.laravel.com/docs/locked).
- Row IDs and other parameters passed to methods can't be trusted, so look the
  record up and authorise it.

See the
[Livewire security documentation](https://livewire.laravel.com/docs/security)
for more information.
