<?php

declare(strict_types=1);

namespace Piranha\Grid\Livewire\Concerns\Features;

use Illuminate\Support\Str;
use LogicException;
use Piranha\Grid\Livewire\Component;
use Piranha\Grid\Livewire\Concerns\Foundation\ValidatesGridState;

use function in_array;
use function sprintf;

/**
 * Adds search query capture to the grid. Use getSearch() to retrieve the query
 * and apply it to your dataset.
 *
 * @api
 *
 * @mixin Component
 *
 * @method void resetPage() see HasPages
 */
trait HasSearch
{
    use ValidatesGridState;

    public ?string $query = null;

    /**
     * @internal
     */
    private int $_minChars = 3;

    final public function bootHasSearch(): void
    {
        if (!in_array(HasPages::class, class_uses_recursive(static::class), strict: true)) {
            throw new LogicException(
                sprintf('%s must use %s to use %s.', static::class, HasPages::class, __TRAIT__),
            );
        }

        $this->setRecoverableCallback(static fn (string $key) => $key === 'query');
    }

    public function resetSearch(): void
    {
        $this->query = null;

        $this->resetPage();
    }

    public function search(): void
    {
        $this->resetPage();
    }

    final protected function getSearch(): ?string
    {
        // ignore erroneous values
        if ($this->getErrorBag()->has('query')) {
            return null;
        }

        if (in_array($this->query, [null, ''], strict: true) || Str::length($this->query) < $this->_minChars) {
            return null;
        }

        return $this->query;
    }

    /**
     * @return array<string, string>
     */
    final protected function getSearchRules(): array
    {
        return [
            'query' => 'nullable|string|max:255',
        ];
    }

    final protected function hasSearch(): bool
    {
        return $this->getSearch() !== null;
    }

    /**
     * @return array<string, mixed>
     */
    final protected function initHasSearch(): array
    {
        return [
            'name' => 'search',
            'provides' => [
                'hasActiveSearch' => 'hasSearch',
            ],
            'validation' => [
                'getSearchRules',
            ],
        ];
    }

    final protected function minSearchChars(int $chars): self
    {
        $this->_minChars = $chars;

        return $this;
    }
}
