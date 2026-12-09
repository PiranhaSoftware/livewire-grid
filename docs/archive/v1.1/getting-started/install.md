---
title: Installing PiranhaGrid
description:
  Get up and running with PiranhaGrid in your Laravel Livewire application.
---

# Install PiranhaGrid

## Requirements

- PHP 8.5+
- Livewire 4.4+

## Installation

Install the PiranhaGrid package using Composer:

```shell
composer require piranha-software/livewire-grid
```

Publish the configuration file with:

```shell
php artisan vendor:publish --tag=piranha-grid-config
```

Which creates the `config/piranha-grid.php` configuration file.

## Creating a PiranhaGrid

To create a new PiranhaGrid, extend the `Piranha\Grid\Livewire\Component` class
and implement the `configure()` and `dataset()` methods.

```php
<?php

declare(strict_types=1);

namespace App\Livewire;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Piranha\Grid\Livewire\Component; // [!code focus]

final class UsersGrid extends Component // [!code focus]
{
    protected function configure(): void // [!code focus]
    {
        $this->column('name', 'Name'); // [!code focus]
        $this->column('email', 'Email', type: 'email'); // [!code focus]
    }

    protected function dataset(): LengthAwarePaginator // [!code focus]
    {
        return User::paginate(); // [!code focus]
    }
}
```
