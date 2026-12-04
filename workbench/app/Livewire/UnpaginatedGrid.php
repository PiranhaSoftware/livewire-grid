<?php

declare(strict_types=1);

namespace Workbench\App\Livewire;

use Piranha\Grid\Livewire\Component;
use Workbench\App\Livewire\Concerns\DefinesDemoGrid;

final class UnpaginatedGrid extends Component
{
    use DefinesDemoGrid {
        configure as configureDemo;
    }

    protected bool $paginationEnabled = false;

    protected function configure(): void
    {
        $this->themeClass('table.container', 'max-h-100');

        $this->configureDemo();
    }
}

