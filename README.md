<h1>
  <img alt="PiranhaGrid" src="./docs/public/logo.svg#gh-dark-mode-only" width="420">
  <img alt="PiranhaGrid" src="./docs/public/logo-light.svg#gh-light-mode-only" width="420">
</h1>

![Static Badge](https://img.shields.io/badge/tests-passing-green)
![GitHub License](https://img.shields.io/github/license/PiranhaSoftware/livewire-grid)
[![Latest Version on Packagist](https://img.shields.io/packagist/v/piranha-software/livewire-grid)](https://packagist.org/packages/piranha-software/livewire-grid)
![Packagist Dependency Version](https://img.shields.io/packagist/dependency-v/piranha-software/livewire-grid/php)
![Packagist Dependency Version](https://img.shields.io/packagist/dependency-v/piranha-software/livewire-grid/livewire%2Flivewire?label=livewire)
[![Static Badge](https://img.shields.io/badge/PiranhaSoftware-ff4b0f)](https://grid.piranha.software)

## Aggressively Simple Data Grid for Livewire

Small, yet powerful, PiranhaGrid provides sorting, filtering, searching,
pagination, actions, and more. Wrapped in a fully themeable package that works
with any dataset.

## Full Documentation

Full documentation can be found at
[https://grid.piranha.software](https://grid.piranha.software).

## Quick Start

### Installation

Install PiranhaGrid using Composer:

```shell
composer require piranha-software/livewire-grid
```

Publish the configuration file with:

```shell
php artisan vendor:publish --tag=piranha-grid-config
```

Which creates the `config/piranha-grid.php` configuration file.

### Create

To create a new PiranhaGrid, extend the `Piranha\Grid\Livewire\Component` class
and implement the `configure()` and `dataset()` methods.

```php
<?php

declare(strict_types=1);

namespace App\Livewire;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Piranha\Grid\Livewire\Component;

final class UsersGrid extends Component
{
    protected function configure(): void
    {
        $this->column('name', 'Name');
        $this->column('email', 'Email', type: 'email');
    }

    protected function dataset(): LengthAwarePaginator
    {
        return User::paginate();
    }
}
```

### Render

Just like any other Livewire component, you can render your PiranhaGrid in a
Blade view using the Livewire directive:

```blade
<livewire:users-grid />
```

## Changelog

A list of changes can be found in the [CHANGELOG.md](CHANGELOG.md) file.

## License

[MIT](LICENSE.md) © George Palmer - [Piranha Software](https://piranha.software)

### Vendor Licenses

Flowbite Icons (filter, chevron-sort, chevron-down, chevron-up, close,
trash-bin, info-circle, spinner): [MIT](./VENDOR-LICENSES.md) © 2024 Themesberg

Flowbite Theme (CSS class configurations): [MIT](./VENDOR-LICENSES.md) © 2023
Bergside Inc.
