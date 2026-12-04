<?php

declare(strict_types=1);

namespace Piranha\Grid\Livewire\Concerns\Features;

use Closure;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Locked;
use LogicException;
use Piranha\Grid\Livewire\Component;
use Piranha\Grid\Models\Column;

use function array_filter;
use function array_keys;
use function array_map;
use function compact;
use function count;
use function in_array;
use function sprintf;

/**
 * Adds single and multi-column sorting to a component. Use getSorts() to
 * retrieve the current sorts and apply them to your dataset.
 *
 * @api
 *
 * @mixin Component
 *
 * @method void resetPage() see HasPages
 * @method Collection<string, Column> getColumns() see HasColumns
 */
trait HasSorting
{
    /**
     * @var array<string, 'asc'|'desc'|null>
     */
    #[Locked]
    public array $sorts = [];

    /**
     * @internal
     *
     * @var array<string, 'asc'|'desc'>
     */
    private array $_defaultSorts = [];

    /**
     * @internal
     */
    private bool $_multiSort = false;

    final public function bootHasSorting(): void
    {
        foreach ([HasPages::class, HasColumns::class] as $dep) {
            if (!in_array($dep, class_uses_recursive(static::class), strict: true)) {
                throw new LogicException(
                    sprintf('%s must use %s to use %s.', static::class, $dep, __TRAIT__),
                );
            }
        }

        $this->resetSortsOnBoot();
    }

    public function resetSorts(): void
    {
        $this->sorts = $this->_defaultSorts;
    }

    /**
     * @throws ValidationException
     */
    public function sortBy(string $field, ?string $dir = 'asc'): void
    {
        Validator::make(compact('field', 'dir'), $this->getSortRules())->validate();

        if (!$this->isMultiSort()) {
            // @mago-expect analysis:invalid-property-assignment-value validated
            $this->sorts = [$field => $dir ?? 'asc'];

            $this->resetPage();

            return;
        }

        // @mago-expect analysis:invalid-property-assignment-value validated
        $this->sorts[$field] = $dir;

        $this->resetPage();
    }

    /**
     * @throws ValidationException
     */
    public function toggleSort(string $field): void
    {
        Validator::make(compact('field'), $this->getSortRules())->validate();

        if (!$this->isMultiSort()) {
            $this->sorts = [$field => ($this->sorts[$field] ?? null) === 'asc' ? 'desc' : 'asc'];

            $this->resetPage();

            return;
        }

        $this->sorts[$field] = match ($this->sorts[$field] ?? null) {
            default => 'asc',
            'asc' => 'desc',
            'desc' => null,
        };

        $this->resetPage();
    }

    final protected function applyOrderBy(
        EloquentBuilder|QueryBuilder|Relation $query,
    ): EloquentBuilder|QueryBuilder|Relation {
        foreach ($this->getSorts() as $field => $dir) {
            $by = $this->getColumns()->first(static fn (Column $column): bool => $column->field === $field)?->sortBy;

            if ($by instanceof Closure) {
                $by($query, $dir);

                continue;
            }

            $query->orderBy($by ?? $field, $dir);
        }

        return $query;
    }

    /**
     * @param Collection<array-key, mixed> $collection
     *
     * @return Collection<array-key, mixed>
     */
    final protected function applySortBy(Collection $collection): Collection
    {
        return $collection->sortBy(
            // @mago-expect analysis:less-specific-nested-argument-type false positive
            array_map(
                static fn (string $field, string $dir) => [$field, $dir],
                array_keys($this->getSorts()),
                $this->getSorts(),
            ),
        );
    }

    final protected function defaultSort(string $column, bool $desc = false): self
    {
        $this->_defaultSorts[$column] = $desc ? 'desc' : 'asc';

        return $this;
    }

    /**
     * @param array<string, string> $sorts
     */
    final protected function defaultSorts(array $sorts): self
    {
        $this->multiSort();

        foreach ($sorts as $column => $dir) {
            $this->defaultSort($column, $dir === 'desc');
        }

        return $this;
    }

    /**
     * @return Closure(Column): ?string
     */
    final protected function getSortDirHelper(): Closure
    {
        return fn (Column $column) => $this->sorts[$column->field] ?? null;
    }

    /**
     * @return array<string, mixed>
     */
    final protected function getSortRules(): array
    {
        return [
            'field' => [
                'nullable',
                'string',
                Rule::in(
                    $this
                        ->getColumns()
                        ->filter(static fn (Column $column) => $column->sortable)
                        ->map(static fn (Column $column) => $column->field)
                        ->all(),
                ),
            ],
            'dir' => ['nullable', 'string', Rule::in(['asc', 'desc'])],
        ];
    }

    /**
     * @return array<string, 'asc'|'desc'>
     */
    final protected function getSorts(): array
    {
        // sorts may have reset to null, so we'll filter them out
        return array_filter($this->sorts);
    }

    /**
     * @return Closure(Column): string
     */
    final protected function getToggleSortActionGenerator(): Closure
    {
        return static fn (Column $column) => "toggleSort('" . $column->field . "')";
    }

    final protected function hasSorts(): bool
    {
        return count($this->getSorts()) > 0;
    }

    /**
     * @return array<string, mixed>
     */
    final protected function initHasSorting(): array
    {
        return [
            'name' => 'sorting',
            'provides' => [
                'multiSort' => 'isMultiSort',
                'toggleSortAction' => 'getToggleSortActionGenerator',
                'sortDir' => 'getSortDirHelper',
            ],
        ];
    }

    final protected function isMultiSort(): bool
    {
        return $this->_multiSort;
    }

    final protected function multiSort(): self
    {
        $this->_multiSort = true;

        return $this;
    }

    protected function resetSortsOnBoot(): void
    {
        // when no sorts have been set, we'll assume this is the first boot
        // and apply the defaults
        if (count($this->sorts) === 0) {
            $this->sorts = $this->_defaultSorts;
        }
    }
}
