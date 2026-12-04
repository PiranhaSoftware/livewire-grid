<?php

declare(strict_types=1);

namespace Workbench\App\Livewire;

use Piranha\Grid\Livewire\Component;
use Piranha\Grid\Livewire\Concerns\Features\HasActions;
use Piranha\Grid\Livewire\Concerns\Features\HasFiltering;
use Piranha\Grid\Livewire\Concerns\Features\HasSearch;
use Piranha\Grid\Livewire\Concerns\Features\HasSorting;
use Piranha\Grid\Livewire\Concerns\Features\HasToolbar;
use Workbench\App\Livewire\Concerns\DefinesDemoGrid;

final class FilteringGrid extends Component
{
    use DefinesDemoGrid {
        configure as configureDemo;
    }
    use HasActions;
    use HasFiltering;
    use HasSearch;
    use HasSorting;
    use HasToolbar;

    protected function configure(): void
    {
        $this->scrollToTopOnPagination();

        $this->themeClass('table.container', 'max-h-100');

        $this->configureDemo();

        $this->defaultSort('id');
    }
}

