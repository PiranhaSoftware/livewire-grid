<?php

declare(strict_types=1);

namespace Piranha\Grid\Livewire\Concerns\Features;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use LogicException;
use Piranha\Grid\Livewire\Component;
use Piranha\Grid\Livewire\Concerns\Foundation\HandlesFilters;
use Piranha\Grid\Livewire\Concerns\Foundation\ValidatesGridState;
use Piranha\Grid\Models\Column;

use function array_keys;
use function compact;
use function count;
use function in_array;
use function sprintf;
use function view;

/**
 * Adds simple filtering capabilities to a grid component. Can't be used with
 * HasAdvancedFiltering. Structured filters can be retrieved via getFilters()
 * and applied to your dataset.
 *
 * @api
 *
 * @mixin Component
 *
 * @method array<string, mixed> getViewData()
 * @method void resetPage() see HasPages
 * @method Collection<string, Column> getColumns() see HasColumns
 * @method mixed getColumnValue(mixed $row, string $field) see HasColumns
 */
trait HasFiltering
{
    use HandlesFilters;
    use ValidatesGridState;

    /**
     * @var array<string, array{operator?: string, value?: mixed}>
     */
    public array $filters = [];

    /**
     * @internal
     *
     * @var array<string, array{operator?: string, value: mixed}>
     */
    private array $_defaultFilters = [];

    final public function bootHasFiltering(): void
    {
        if (in_array(HasAdvancedFiltering::class, class_uses_recursive(static::class), strict: true)) {
            throw new LogicException(
                sprintf('%s cannot be used with %s.', HasAdvancedFiltering::class, __TRAIT__),
            );
        }

        foreach ([HasPages::class, HasColumns::class] as $dep) {
            if (!in_array($dep, class_uses_recursive(static::class), strict: true)) {
                throw new LogicException(
                    sprintf('%s must use %s to use %s.', static::class, $dep, __TRAIT__),
                );
            }
        }

        $this->resetFiltersOnBoot();

        $this->setRecoverableCallback(
            static fn (string $key) => preg_match('/^filters\.[^.]+\.value(?:\.|$)/', $key) === 1,
        );
    }

    public function resetFilters(): void
    {
        $this->filters = $this->_defaultFilters;

        $this->resetPage();
    }

    final protected function defaultFilter(string $field, mixed $value, ?string $operator = null): self
    {
        $row = ['value' => $value];

        if ($operator !== null) {
            $row['operator'] = $operator;
        }

        $this->_defaultFilters[$this->removeDotNotation($field)] = $row;

        return $this;
    }

    /**
     * @param array<string, mixed> $filters field => value
     */
    final protected function defaultFilters(array $filters): self
    {
        // @mago-expect analysis:mixed-assignment $value
        foreach ($filters as $field => $value) {
            $this->defaultFilter($field, $value);
        }

        return $this;
    }

    /**
     * @return Closure(Column, int): (View|string)
     */
    final protected function getFilterErrorsRenderer(): Closure
    {
        // @mago-expect analysis:unused-parameter $i
        return fn (Column $column, int $i) => $this->renderFilterErrors($column);
    }

    /**
     * @return Closure(Column): (View|string)
     */
    final protected function getFilterRenderer(): Closure
    {
        return function (Column $column): View|string {
            $i = 0; // just the one filter
            $filter = $column->filter;

            if ($filter === null) {
                return '';
            }

            $filter = $this->withFilterOptions($filter);

            $operator =
                $this->filters[$this->removeDotNotation($column->field)]['operator'] ?? $this->getFilterOperator($column->field);

            return view(
                $filter->getViewPath(),
                [
                    ...$this->getViewData(),
                    ...$filter->viewData,
                    ...compact('filter', 'column', 'i', 'operator'),
                    'constraints' => $filter->constraints(),
                ],
            );
        };
    }

    /**
     * @return array<string, mixed>
     */
    final protected function getFilterRules(): array
    {
        $rules = [
            'filters' => [
                Rule::array(
                    $this
                        ->getColumns()
                        ->where('filter', '!==', null)
                        ->map(fn (Column $column) => $this->removeDotNotation($column->field))
                        ->all(),
                ),
            ],
            'filters.*' => [Rule::array(['operator', 'value'])],
        ];

        foreach ($this->getColumns()->where('filter', '!==', null) as $column) {
            $filter = $column->filter;

            if ($filter === null) {
                continue;
            }

            $key = $this->removeDotNotation($column->field);

            // a filter without operators will fail
            $rules["filters.{$key}.operator"] = ['sometimes', 'string', Rule::in(array_keys($filter->operators))];

            // @mago-expect analysis:mixed-assignment $valueRules
            foreach ($filter->handler()->rules() as $path => $valueRules) {
                $rules["filters.{$key}.value" . ($path === '' ? '' : ".{$path}")] = $valueRules;
            }
        }

        return $rules;
    }

    /**
     * @return array<string, array{mode: string, rows: list<array{operator: string, value: mixed}>}>
     */
    final protected function getFilters(): array
    {
        $filters = [];

        foreach ($this->filters as $key => $row) {
            // ignore erroneous values
            if ($this->hasFilterErrors($key)) {
                continue;
            }

            $normalised = $this->normaliseFilterRow($key, $row);

            if ($normalised !== null) {
                $filters[$this->revertDotNotation($key)] = ['mode' => 'and', 'rows' => [$normalised]];
            }
        }

        return $filters;
    }

    /**
     * @return Closure(Column, int): string
     */
    final protected function getFilterValueKeyGenerator(): Closure
    {
        // @mago-expect analysis:unused-parameter $i
        return fn (Column $column, int $i) => 'filters.' . $this->removeDotNotation($column->field) . '.value';
    }

    final protected function hasFilters(): bool
    {
        return $this->getFilters() !== [];
    }

    /**
     * @return array<string, mixed>
     */
    final protected function initHasFiltering(): array
    {
        return [
            'name' => 'filtering',
            'provides' => [
                'hasActiveFilters' => 'hasFilters',
                'renderFilter' => 'getFilterRenderer',
                'renderFilterErrors' => 'getFilterErrorsRenderer',
                'filterValueKey' => 'getFilterValueKeyGenerator',
            ],
            'validation' => [
                'getFilterRules',
            ],
        ];
    }

    protected function resetFiltersOnBoot(): void
    {
        // when no filters have been set, we'll assume this is the first boot
        // and apply the defaults
        if (count($this->filters) === 0) {
            $this->filters = $this->_defaultFilters;
        }
    }
}
