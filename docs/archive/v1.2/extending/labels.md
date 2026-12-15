---
title: Custom Labels
description: Add your own column heading types to PiranhaGrid.
---

# Custom Labels

A label is a column's heading. Like a column, a label type is a Blade view, so
you can render headings with icons, tooltips, or anything else.

## Creating a Label Type

Create a view that renders `$label`:

```blade
{{-- resources/views/labels/hint.blade.php --}}
<span title="{{ $hint }}">
  {{ $label->text }}
</span>
```

Register it in `config/piranha-grid.php` under `labels`, mapping the type name
to the view:

```php
'labels' => [
    'text' => 'piranha-grid.theme::labels.text',
    'hint' => 'labels.hint', // [!code focus]
],
```

Alternatively, you can register it in code, such as from a service provider:

```php
use Piranha\Grid\Models\Label;

Label::addType('hint', 'labels.hint');
```

Then use the type with a column:

```php
$this->column(
    'mrr',
    $this
        ->label('MRR', 'hint')
        ->viewData(['hint' => 'Monthly recurring revenue']),
);
```

## View Data

A label view receives:

| Variable  | Description   |
| --------- | ------------- |
| `$label`  | The `Label`.  |
| `$column` | The `Column`. |

It also receives the grid's
[view data and helpers](../themes/configure.md#view-data-and-helpers).

## Overriding a Single Label

To use a view for a single label without registering a type, use `view()`:

```php
$this
    ->label('MRR')
    ->view('labels.hint', ['hint' => 'Monthly recurring revenue']);
```

## Sorting

A sortable column renders its label inside the sort button, so keep labels free
of interactive elements such as links.
