---
title: Custom Filters
description: Add your own filter types to PiranhaGrid.
---

# Custom Filters

Filters have a number of responsibilities: they validate and normalise their
value, filter queries and in-memory data, and render their input.

## Creating a Filter Type

A filter type implements `Piranha\Grid\Filters\Contracts\Filterable`:

| Method                                             | Description                                                 |
| -------------------------------------------------- | ----------------------------------------------------------- |
| `filterName(): string`                             | The filter's name.                                          |
| `operators(): array`                               | The operators as `name => label`. The first is the default. |
| `view(): string`                                   | The view that renders the input.                            |
| `rules(): array`                                   | Laravel validation rules for the value.                     |
| `normalise(string $operator, mixed $value): mixed` | Cleans the submitted value. Return `null` to ignore it.     |
| `emptyValue(): mixed`                              | The value of an unset filter.                               |

The `rules()` keys are relative to the value: `''` applies to the value itself,
whereas `'min'` would apply to `value.min`, for example.

To filter data, also implement one or both of:

| Interface      | Method                                                                       | Used by               |
| -------------- | ---------------------------------------------------------------------------- | --------------------- |
| `BuildsQuery`  | `apply(Builder $query, string $field, string $operator, mixed $value): void` | `applyQueryFilters()` |
| `MatchesValue` | `matches(mixed $value, string $operator, mixed $expected): bool`             | `applyFilters()`      |

If you plan on implementing your filter away from the grid, for example below a
service layer, you need not implement either of these interfaces. The structured
filter data will still be available from `getFilters()`.

The `ChecksOperators` trait adds `checkOperator()`, which throws an
`OperatorNotSupportedException` for an operator the filter doesn't have. You
should call it first in `apply()` and/or `matches()`.

### Example Filter

A filter that matches the domain of an email address:

```php
<?php

declare(strict_types=1);

namespace App\Filters;

use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Piranha\Grid\Filters\Concerns\ChecksOperators;
use Piranha\Grid\Filters\Contracts\BuildsQuery;
use Piranha\Grid\Filters\Contracts\MatchesValue;
use Piranha\Grid\Filters\StringFilter;

final class EmailDomainFilter extends StringFilter implements BuildsQuery, MatchesValue
{
    use ChecksOperators;

    public function apply(EloquentBuilder|QueryBuilder $query, string $field, string $operator, mixed $value): void
    {
        $this->checkOperator($operator);

        // we'll pretend we escaped the wildcards for this example
        $query->where($field, 'like', '%@' . $value);
    }

    public function filterName(): string
    {
        return 'email-domain';
    }

    public function matches(mixed $value, string $operator, mixed $expected): bool
    {
        $this->checkOperator($operator);

        return is_string($value)
            && is_string($expected)
            && str_ends_with(mb_strtolower($value), '@' . mb_strtolower($expected));
    }

    public function operators(): array
    {
        return ['is' => __('Domain is')];
    }

    public function view(): string
    {
        return 'filters.email-domain';
    }
}
```

### The View

The view renders the input, and receives:

| Variable       | Description                                                          |
| -------------- | -------------------------------------------------------------------- |
| `$filter`      | The column's `Filter`, with its `label`, `options`, and `operators`. |
| `$column`      | The `Column`.                                                        |
| `$i`           | The filter's position. `0` for simple filtering.                     |
| `$operator`    | The selected operator.                                               |
| `$constraints` | The filter's constraints, from `AcceptsParams`, or an empty array.   |

It also receives the grid's
[view data and helpers](../themes/configure.md#view-data-and-helpers).

```blade
{{-- resources/views/filters/email-domain.blade.php --}}
<input type="text" @class([
    "pg-filters__email-domain",
    $renderThemeClass("filters.email-domain"),
])
  wire:model.live="{{ $filterValueKey($column, $i) }}"
  placeholder="{{ $filter->label }}">

{{ $renderFilterErrors($column, $i) }}
```

If the view is for a particular theme, give it a name in
`piranha-grid.theme::filters.*` instead, so that it is found through the
[theme stack](../themes/configure.md#theme-stack).

## Registering a Filter Type

Register the type in `config/piranha-grid.php` under `filters`:

```php
'filters' => [
    // ...
    'email-domain' => \App\Filters\EmailDomainFilter::class, // [!code focus]
],
```

Or in code, such as in a service provider:

```php
use Piranha\Grid\Models\Filter;

Filter::addType('email-domain', EmailDomainFilter::class);
```

Then use it on a column:

```php
$this
    ->column('email', 'Email', type: 'email')
    ->filter(type: 'email-domain');
```

## Params

A filter type can accept [params](../digging-deeper/filtering.md), such as the
`min` and `max` of the `text` filter.

Implement `AcceptsParams` and use the `AcceptsParameters` trait:

```php
use Piranha\Grid\Filters\Concerns\AcceptsParameters;
use Piranha\Grid\Filters\Contracts\AcceptsParams;

final class EmailDomainFilter implements AcceptsParams //...
{
    use AcceptsParameters;
    use ChecksOperators;

    protected function paramNames(): array
    {
        return ['allowed'];
    }

    protected function checkParams(array $params): void
    {
        // validate the values
    }

    public function constraints(): array
    {
        // values for view and validation, such as in rules()
        return ['allowed' => $this->param('allowed')];
    }

    //...
}
```
