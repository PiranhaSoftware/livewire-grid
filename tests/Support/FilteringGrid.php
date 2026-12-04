<?php

declare(strict_types=1);

namespace Piranha\Grid\Tests\Support;

use Piranha\Grid\Livewire\Concerns\Features\HasFiltering;

final class FilteringGrid extends GridHarness
{
    use HasFiltering;
}
