<?php

declare(strict_types=1);

namespace Piranha\Grid\Tests\Support;

use Override;
use Piranha\Grid\Filters\StringFilter;

final class BareFilter extends StringFilter
{
    #[Override]
    public function filterName(): string
    {
        return 'bare';
    }

    #[Override]
    public function operators(): array
    {
        return [];
    }

    #[Override]
    public function view(): string
    {
        return 'piranha-grid.theme::filters.text';
    }
}
