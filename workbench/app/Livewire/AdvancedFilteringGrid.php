<?php

declare(strict_types=1);

namespace Workbench\App\Livewire;

use Piranha\Grid\Livewire\Component;
use Piranha\Grid\Livewire\Concerns\Features\HasActions;
use Piranha\Grid\Livewire\Concerns\Features\HasAdvancedFiltering;
use Piranha\Grid\Livewire\Concerns\Features\HasSearch;
use Piranha\Grid\Livewire\Concerns\Features\HasSorting;
use Piranha\Grid\Livewire\Concerns\Features\HasToolbar;
use Workbench\App\Livewire\Concerns\DefinesDemoGrid;

final class AdvancedFilteringGrid extends Component
{
    use DefinesDemoGrid {
        configure as configureDemo;
    }
    use HasActions;
    use HasAdvancedFiltering;
    use HasSearch;
    use HasSorting;
    use HasToolbar;

    protected function configure(): void
    {
        $this->configureDemo();

        $this
            ->useTheme('custom')
            ->withAttribute('data-theme', 'retro')
            ->themeClass('piranha-grid', 'bg-transparent');

        $this->multiSort();
        $this->defaultSorts(['city' => 'asc', 'name' => 'asc']);
    }
}

