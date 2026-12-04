<?php

declare(strict_types=1);

namespace Piranha\Grid\Tests\Support;

use Piranha\Grid\Livewire\Concerns\Features\HasActions;

final class CustomActionsGrid extends GridHarness
{
    use HasActions;

    /**
     * @param array<string, mixed> $data
     */
    protected function renderActions(array $data): string
    {
        return 'custom actions for ' . $data['row']->name;
    }
}
