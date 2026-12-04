<?php

declare(strict_types=1);

namespace Piranha\Grid\Tests\Support;

use Piranha\Grid\Livewire\Concerns\Features\HasAdvancedFiltering;

final class AdvancedFilteringGrid extends GridHarness
{
    use HasAdvancedFiltering;
}
