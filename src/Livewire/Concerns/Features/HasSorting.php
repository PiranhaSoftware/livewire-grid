<?php

declare(strict_types=1);

namespace Piranha\Grid\Livewire\Concerns\Features;

use BackedEnum;
use Closure;
use DateTimeInterface;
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
use Stringable;

use function array_filter;
use function array_map;
use function compact;
use function count;
use function data_get;
use function in_array;
use function is_bool;
use function is_float;
use function is_int;
use function is_scalar;
use function is_string;
use function mb_strtolower;
use function sprintf;
use function strcmp;
use function usort;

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

    /**
     * Compares two sort values, narrowing their types so the comparison is
     * predictable.
     *
     * @internal
     */
    private static function compareSortValues(mixed $a, mixed $b): int
    {
        if ($a instanceof BackedEnum) {
            $a = $a->value;
        }

        if ($b instanceof BackedEnum) {
            $b = $b->value;
        }

        if ($a === null || $b === null) {
            return ($a === null ? 0 : 1) - ($b === null ? 0 : 1);
        }

        if ((is_int($a) || is_float($a)) && (is_int($b) || is_float($b))) {
            return $a <=> $b;
        }

        if (is_string($a) && is_string($b)) {
            return $a <=> $b;
        }

        if (is_bool($a) && is_bool($b)) {
            return $a <=> $b;
        }

        if ($a instanceof DateTimeInterface && $b instanceof DateTimeInterface) {
            return $a <=> $b;
        }

        if ((is_scalar($a) || $a instanceof Stringable) && (is_scalar($b) || $b instanceof Stringable)) {
            return strcmp((string) $a, (string) $b);
        }

        return 0;
    }

    /**
     * @internal
     */
    private static function normalizeSortValue(mixed $value, bool $caseInsensitive): mixed
    {
        if ($caseInsensitive && is_string($value)) {
            return mb_strtolower($value);
        }

        if ($caseInsensitive && $value instanceof Stringable) {
            return mb_strtolower((string) $value);
        }

        return $value;
    }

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
        $sorts = $this->getSorts();

        if (count($sorts) === 0) {
            return $collection;
        }

        $columns = $this->getColumns();

        /** @var list<array{Closure(mixed): mixed, bool}> $extractors */
        $extractors = [];

        /** @var list<bool> $descending */
        $descending = [];

        foreach ($sorts as $field => $dir) {
            $column = $columns->first(static fn (Column $column): bool => $column->field === $field);

            $extractors[] = [
                $column->sortKey ?? static fn (mixed $row): mixed => data_get($row, $field),
                $column->sortCaseInsensitive ?? false,
            ];
            $descending[] = $dir === 'desc';
        }

        /** @var list<array{key: array-key, row: mixed, values: list<mixed>}> $entries */
        $entries = [];

        // @mago-expect analysis:mixed-assignment
        foreach ($collection->all() as $key => $row) {
            $entries[] = [
                'key' => $key,
                'row' => $row,
                'values' => array_map(
                    static fn (array $extractor): mixed => self::normalizeSortValue($extractor[0]($row), $extractor[1]),
                    $extractors,
                ),
            ];
        }

        usort($entries, static function (array $a, array $b) use ($descending): int {
            // @mago-expect analysis:mixed-assignment
            foreach ($a['values'] as $i => $value) {
                $result = self::compareSortValues($value, $b['values'][$i] ?? null);

                if ($result !== 0) {
                    return $descending[$i] ?? false ? -$result : $result;
                }
            }

            return 0;
        });

        $items = [];

        foreach ($entries as $entry) {
            $items[$entry['key']] = $entry['row'];
        }

        return new Collection($items);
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
