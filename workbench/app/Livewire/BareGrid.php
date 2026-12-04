<?php

declare(strict_types=1);

namespace Workbench\App\Livewire;

use Piranha\Grid\Livewire\Component;
use Workbench\App\Livewire\Concerns\DefinesDemoGrid;

final class BareGrid extends Component
{
    use DefinesDemoGrid;
}

