---
title: PiranhaToast
description:
  Show grid validation errors as toasts with the optional PiranhaToast package.
---

# PiranhaToast

PiranhaGrid can show validation errors as toasts using
[PiranhaToast](https://toast.piranha.software).

## Install

```bash
composer require piranha-software/laravel-toast
```

Then follow the [PiranhaToast documentation](https://toast.piranha.software) to
add the `<x-piranha-toast::toaster />` component to your layout.

## What Is Toasted

Errors the user can fix are toasted, such as a search query that is too long, or
a filter value that fails its rules. See
[Security](../digging-deeper/security.md) for how the grid treats invalid state.

Each error is toasted once, when it first appears. Re-rendering the grid while
the error is still present does not repeat the toast.

## Configure

Configure toasts in the `config/piranha-grid.php` configuration file:

```php
// show grid validation errors as toasts
'toast_errors' => true,

// hide the inline error messages when toasts are enabled
'toast_hides_errors' => false,
```
