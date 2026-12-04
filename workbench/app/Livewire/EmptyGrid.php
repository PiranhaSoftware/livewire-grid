<?php

declare(strict_types=1);

namespace Workbench\App\Livewire;

use Piranha\Grid\Livewire\Component;
use Piranha\Grid\Livewire\Concerns\Features\HasSearch;
use Piranha\Grid\Livewire\Concerns\Features\HasToolbar;
use Workbench\App\Livewire\Concerns\DefinesDemoGrid;

final class EmptyGrid extends Component
{
    use DefinesDemoGrid;
    use HasSearch;
    use HasToolbar;

    protected function dataset(): iterable
    {
        return [];
    }
}

