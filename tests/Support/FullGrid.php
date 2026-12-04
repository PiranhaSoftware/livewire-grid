<?php

declare(strict_types=1);

namespace Piranha\Grid\Tests\Support;

use Piranha\Grid\Livewire\Concerns\Features\HasActions;
use Piranha\Grid\Livewire\Concerns\Features\HasFiltering;
use Piranha\Grid\Livewire\Concerns\Features\HasSearch;
use Piranha\Grid\Livewire\Concerns\Features\HasSorting;
use Piranha\Grid\Livewire\Concerns\Features\HasToolbar;

final class FullGrid extends GridHarness
{
    use HasActions;
    use HasFiltering;
    use HasSearch;
    use HasSorting;
    use HasToolbar;
}
