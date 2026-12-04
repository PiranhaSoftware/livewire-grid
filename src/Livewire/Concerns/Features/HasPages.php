<?php

declare(strict_types=1);

namespace Piranha\Grid\Livewire\Concerns\Features;

use Illuminate\Contracts\Pagination\CursorPaginator;
use Illuminate\Contracts\Pagination\Paginator;
use Livewire\Features\SupportPagination\WithoutUrlPagination;
use Livewire\WithPagination;
use Piranha\Grid\Livewire\Component;
use UnexpectedValueException;

/**
 * Required concern. Adds optional pagination to the grid.
 *
 * @internal
 *
 * @mixin Component
 *
 * @method iterable<array-key, mixed> getDataset()
 */
trait HasPages
{
    use WithoutUrlPagination;
    use WithPagination;

    /**
     * @internal
     */
    private bool $_scrollToTopOnPagination = false;

    protected function hasPages(): bool
    {
        $dataset = $this->getDataset();

        if ($dataset instanceof CursorPaginator) {
            throw new UnexpectedValueException(
                'Cursor paginators are not supported. Use paginate() or simplePaginate() instead.',
            );
        }

        return $this->hasPagination($dataset) && $dataset->hasPages();
    }

    protected function hasPagination(mixed $dataset): bool
    {
        return $dataset instanceof Paginator;
    }

    /**
     * @return array<string, mixed>
     */
    final protected function initHasPages(): array
    {
        return [
            'name' => 'pages',
            'provides' => [
                'hasPages' => 'hasPages',
                'scrollToTopOnPagination' => 'shouldScrollToTopOnPagination',
            ],
        ];
    }

    final protected function scrollToTopOnPagination(bool $scroll = true): self
    {
        $this->_scrollToTopOnPagination = $scroll;

        return $this;
    }

    final protected function shouldScrollToTopOnPagination(): bool
    {
        return $this->_scrollToTopOnPagination;
    }
}
