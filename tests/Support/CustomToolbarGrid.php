<?php

declare(strict_types=1);

namespace Piranha\Grid\Tests\Support;

use Piranha\Grid\Livewire\Concerns\Features\HasToolbar;

final class CustomToolbarGrid extends GridHarness
{
    use HasToolbar;

    /**
     * @param array<string, mixed> $data
     */
    protected function renderToolbar(array $data): string
    {
        return 'custom toolbar method';
    }
}
