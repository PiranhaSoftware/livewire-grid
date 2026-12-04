<?php

declare(strict_types=1);

namespace Piranha\Grid\Tests\Support;

use Piranha\Grid\Livewire\Concerns\Features\HasSorting;

final class SortingGrid extends GridHarness
{
    use HasSorting;
}
