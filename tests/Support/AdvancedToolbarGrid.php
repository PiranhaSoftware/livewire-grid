<?php

declare(strict_types=1);

namespace Piranha\Grid\Tests\Support;

use Piranha\Grid\Livewire\Concerns\Features\HasAdvancedFiltering;
use Piranha\Grid\Livewire\Concerns\Features\HasToolbar;

final class AdvancedToolbarGrid extends GridHarness
{
    use HasAdvancedFiltering;
    use HasToolbar;
}
