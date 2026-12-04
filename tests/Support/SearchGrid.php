<?php

declare(strict_types=1);

namespace Piranha\Grid\Tests\Support;

use Piranha\Grid\Livewire\Concerns\Features\HasSearch;

final class SearchGrid extends GridHarness
{
    use HasSearch;
}
