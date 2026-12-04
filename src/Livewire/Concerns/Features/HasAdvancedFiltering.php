<?php

declare(strict_types=1);

namespace Piranha\Grid\Livewire\Concerns\Features;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use LogicException;
use Piranha\Grid\Livewire\Component;
use Piranha\Grid\Livewire\Concerns\Foundation\HandlesFilters;
use Piranha\Grid\Livewire\Concerns\Foundation\ValidatesGridState;
use Piranha\Grid\Models\Column;

use function __;
use function array_key_exists;
use function array_keys;
use function class_uses_recursive;
use function count;
use function in_array;
use function sprintf;
use function str_replace;
use function view;

/**
 * Adds advanced filtering capabilities to a grid component. Can't be used with
 * HasFiltering. Structured filters can be retrieved via getFilters() and
 * applied to your dataset.
 *
 *
 * @api
 *
 * @mixin Component
 *
 * @method string getTableName()
 * @method array<string, mixed> getViewData()
 * @method void resetPage() see HasPages
 * @method Collection<string, Column> getColumns() see HasColumns
 * @method mixed getColumnValue(mixed $row, string $field) see HasColumns
 */
trait HasAdvancedFiltering
{
    use HandlesFilters;
    use ValidatesGridState;

    /**
     * @var array<string, string>
     */
    public array $modes = [];

    /**
     * @var array<string, array<int, array{operator: string, value: mixed}>>
     */
    public array $filters = [];

    public function addFilter(string $field): void
    {
        $fieldKey = $this->removeDotNotation($field);
        $operator = $this->getFilterOperator($field);

        $this->filters[$fieldKey][] = [
            'operator' => $operator,
            'value' => $this->getFilterDefinition($field)->handler()->emptyValue(),
        ];

        $this->resetPage();
    }

    final public function bootHasAdvancedFiltering(): void
    {
        if (in_array(HasFiltering::class, class_uses_recursive(static::class), strict: true)) {
            throw new LogicException(
                sprintf('%s cannot be used with %s.', HasFiltering::class, __TRAIT__),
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
            static fn (string $key) => preg_match('/^filters\.[^.]+\.(?:\d+\.)?value(?:\.|$)/', $key) === 1,
        );
    }

    public function removeFilter(string $field, int $i): void
    {
        $fieldKey = $this->removeDotNotation($field);

        unset($this->filters[$fieldKey][$i]);

        $this->resetPage();
    }

    public function resetFilters(): void
    {
        $this->filters = [];

        $this->setDefaultModes();

        $this->resetPage();
    }

    /**
     * @return Closure(Column): string
     */
    final protected function getFilterAddActionGenerator(): Closure
    {
        return static fn (Column $column) => "addFilter('" . $column->field . "')";
    }

    /**
     * @return Closure(Column, int): (View|string)
     */
    final protected function getFilterErrorsRenderer(): Closure
    {
        return $this->renderFilterErrors(...);
    }

    /**
     * @return Closure(Column): string
     */
    final protected function getFilterModalIdGenerator(): Closure
    {
        // the modal id must be valid js variable name
        return fn (Column $column): string => '_'
        . str_replace(
            search: '.',
            replace: '_',
            subject: Str::camel(
                // we'll use the column name as multiple columns may exist for the
                // same field - the filters will be in-sync due to the matching
                // field names
                $this->getTableName() . '-' . $column->name . '-modal',
            ),
        );
    }

    /**
     * @return Closure(Column): string
     */
    final protected function getFilterModeKeyGenerator(): Closure
    {
        return fn (Column $column) => 'modes.' . $this->removeDotNotation($column->field);
    }

    /**
     * @return array<string, string>
     */
    final protected function getFilterModeOptions(): array
    {
        // @mago-expect analysis:invalid-return-statement __ returns string|array
        return ['and' => __('AND'), 'or' => __('OR')];
    }

    /**
     * @return array<string, mixed>
     */
    final protected function getFilterModeRules(): array
    {
        return [
            'modes' => [
                Rule::array(
                    $this
                        ->getColumns()
                        ->where('filter', '!==', null)
                        ->map(fn (Column $column) => $this->removeDotNotation($column->field))
                        ->all(),
                ),
            ],
            'modes.*' => 'string|in:and,or',
        ];
    }

    /**
     * @return Closure(Column, int): string
     */
    final protected function getFilterOperatorKeyGenerator(): Closure
    {
        return fn (Column $column, int $i) => (
            'filters.' . $this->removeDotNotation($column->field) . '.' . $i . '.operator'
        );
    }

    /**
     * @return Closure(Column, int): string
     */
    final protected function getFilterRemoveActionGenerator(): Closure
    {
        return static fn (Column $column, int $i) => "removeFilter('" . $column->field . "', '" . $i . "')";
    }

    /**
     * @return Closure(Column, int): (View|string)
     */
    final protected function getFilterRenderer(): Closure
    {
        return function (Column $column, int $i): View|string {
            $filter = $column->filter;

            if ($filter === null) {
                return '';
            }

            $filter = $this->withFilterOptions($filter);

            $operator =
                $this->filters[$this->removeDotNotation($column->field)][$i]['operator'] ?? $this->getFilterOperator($column->field);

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
            'filters.*' => 'array',
            'filters.*.*' => [
                Rule::array(['operator', 'value']),
            ],
        ];

        foreach ($this->getColumns()->where('filter', '!==', null) as $column) {
            $filter = $column->filter;

            if ($filter === null) {
                continue;
            }

            $key = $this->removeDotNotation($column->field);
            $operators = array_keys($filter->operators);

            // a filter without operators will fail
            $rules["filters.{$key}.*.operator"] = ['string', Rule::in($operators)];

            // @mago-expect analysis:mixed-assignment $valueRules
            foreach ($filter->handler()->rules() as $path => $valueRules) {
                $rules["filters.{$key}.*.value" . ($path === '' ? '' : ".{$path}")] = $valueRules;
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

        foreach ($this->filters as $key => $rows) {
            $applied = [];

            foreach ($rows as $i => $row) {
                // ignore erroneous values
                if ($this->hasFilterErrors($key, $i)) {
                    continue;
                }

                $normalised = $this->normaliseFilterRow($key, $row);

                if ($normalised !== null) {
                    $applied[] = $normalised;
                }
            }

            if ($applied !== []) {
                $filters[$this->revertDotNotation($key)] = [
                    'mode' => $this->modes[$key] ?? 'and',
                    'rows' => $applied,
                ];
            }
        }

        return $filters;
    }

    /**
     * @return Closure(Column): array<int, array{operator: string, value: mixed}>
     */
    final protected function getFiltersByColumnHelper(): Closure
    {
        return fn (Column $column) => $this->filters[$this->removeDotNotation($column->field)] ?? [];
    }

    /**
     * @return Closure(Column, int): string
     */
    final protected function getFilterValueKeyGenerator(): Closure
    {
        return fn (Column $column, int $i) => (
            'filters.' . $this->removeDotNotation($column->field) . '.' . $i . '.value'
        );
    }

    /**
     * @return Closure(Column): bool
     */
    final protected function getHasFiltersAppliedHelper(): Closure
    {
        return function (Column $column): bool {
            $fieldKey = $this->removeDotNotation($column->field);

            return array_key_exists($fieldKey, $this->filters) && count($this->filters[$fieldKey]) > 0;
        };
    }

    final protected function hasFilters(): bool
    {
        return $this->getFilters() !== [];
    }

    /**
     * @return array<string, mixed>
     */
    final protected function initHasAdvancedFiltering(): array
    {
        return [
            'name' => 'advanced-filtering',
            'provides' => [
                'hasActiveFilters' => 'hasFilters',
                'filterModalId' => 'getFilterModalIdGenerator',
                'hasFiltersApplied' => 'getHasFiltersAppliedHelper',
                'filterModeKey' => 'getFilterModeKeyGenerator',
                'filterModeOptions' => 'getFilterModeOptions',
                'filterAddAction' => 'getFilterAddActionGenerator',
                'filterRemoveAction' => 'getFilterRemoveActionGenerator',
                'filtersByColumn' => 'getFiltersByColumnHelper',
                'filterOperatorKey' => 'getFilterOperatorKeyGenerator',
                'filterValueKey' => 'getFilterValueKeyGenerator',
                'renderFilter' => 'getFilterRenderer',
                'renderFilterErrors' => 'getFilterErrorsRenderer',
            ],
            'validation' => [
                'getFilterModeRules',
                'getFilterRules',
            ],
        ];
    }

    protected function resetFiltersOnBoot(): void
    {
        if (count($this->modes) === 0) {
            $this->setDefaultModes();
        }
    }

    final protected function setDefaultModes(): void
    {
        $this->modes = $this
            ->getColumns()
            ->where('filter', '!==', null)
            ->mapWithKeys(fn (Column $column) => [
                $this->removeDotNotation($column->field) => 'and',
            ])
            ->all();
    }
}
