<?php

declare(strict_types=1);

namespace Piranha\Grid\Livewire\Concerns\Foundation;

/**
 * @api
 */
trait HandlesFilters
{
    use AppliesFilters;
    use AppliesQueryFilters;
    use RendersFilterErrors;
    use ResolvesFilterOptions;
}
