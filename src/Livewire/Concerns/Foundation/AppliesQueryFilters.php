<?php

declare(strict_types=1);

namespace Piranha\Grid\Livewire\Concerns\Foundation;

use Closure;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Support\Str;
use InvalidArgumentException;
use Piranha\Grid\Filters\Contracts\BuildsQuery;
use Piranha\Grid\Filters\Contracts\NegatesOperators;
use Piranha\Grid\Models\Filter;

use function array_key_exists;
use function count;
use function method_exists;
use function str_contains;

/**
 * Filters a database.
 *
 * @internal
 */
trait AppliesQueryFilters
{
    use LooksUpFilters;

    /**
     * @return array<string, array{mode: string, rows: list<array{operator: string, value: mixed}>}>
     */
    abstract protected function getFilters(): array;

    /**
     * @template TQuery of EloquentBuilder|QueryBuilder|Relation
     *
     * @param TQuery $query
     *
     * @return TQuery
     */
    final protected function applyQueryFilters(
        EloquentBuilder|QueryBuilder|Relation $query,
    ): EloquentBuilder|QueryBuilder|Relation {
        foreach ($this->getFilters() as $field => $group) {
            $apply = $this->getFilterQueryBuilder($field);
            $rows = $group['rows'];

            if (count($rows) === 1) {
                $row = $rows[0];

                $query->where(static fn (EloquentBuilder|QueryBuilder $query) => $apply(
                    $query,
                    $row['operator'],
                    $row['value'],
                ));

                continue;
            }

            $boolean = $group['mode'] === 'or' ? 'or' : 'and';

            $query->where(static function (EloquentBuilder|QueryBuilder $query) use ($rows, $apply, $boolean): void {
                foreach ($rows as $row) {
                    $query->where(
                        static fn (EloquentBuilder|QueryBuilder $nested) => $apply(
                            $nested,
                            $row['operator'],
                            $row['value'],
                        ),
                        boolean: $boolean,
                    );
                }
            });
        }

        return $query;
    }

    /**
     * @return Closure(EloquentBuilder|QueryBuilder, string, mixed): void
     */
    private function getFilterQueryBuilder(string $field): Closure
    {
        $filter = $this->getFilterDefinition($field);
        $callback = $filter->queryCallback;
        // the state key is the field, but the query may target another column
        $target = $filter->column ?? $field;
        $overrides = $filter->operatorHandlers;

        if ($callback !== null) {
            return static function (EloquentBuilder|QueryBuilder $query, string $operator, mixed $value) use (
                $callback,
                $overrides,
                $target,
            ): void {
                if (array_key_exists($operator, $overrides)) {
                    $overrides[$operator]($query, $target, $value);

                    return;
                }

                $callback($query, $target, $operator, $value);
            };
        }

        $handler = $filter->handler();

        if (!$handler instanceof BuildsQuery && $overrides === []) {
            throw new InvalidArgumentException(
                "The '{$filter->type}' filter type cannot filter queries. "
                . $handler::class
                . ' must implement '
                . BuildsQuery::class
                . ", or the filter must use 'using()'.",
            );
        }

        /**
         * @mago-ignore analysis:all $handler->apply() 5 false positives ¯\_(ツ)_/¯
         */
        return function (EloquentBuilder|QueryBuilder $query, string $operator, mixed $value) use (
            $handler,
            $filter,
            $overrides,
            $target,
        ): void {
            [$relation, $column] = $this->resolveFilterRelation($query, $filter, $target);

            $apply = static function (EloquentBuilder|QueryBuilder $query, string $column) use (
                $handler,
                $overrides,
                $operator,
                $value,
            ): void {
                if (array_key_exists($operator, $overrides)) {
                    $overrides[$operator]($query, $column, $value);

                    return;
                }

                if (!$handler instanceof BuildsQuery) {
                    throw new InvalidArgumentException("Operator '{$operator}' has no query handler.");
                }

                $handler->apply($query, $column, $operator, $value);
            };

            if ($relation === null || !$query instanceof EloquentBuilder) {
                $apply($query, $target);

                return;
            }

            $method = 'whereHas';
            $negated = $handler instanceof NegatesOperators && !array_key_exists($operator, $overrides)
                ? $handler->negatedOperators()
                : [];

            if (array_key_exists($operator, $negated)) {
                $operator = $negated[$operator];
                $method = 'whereDoesntHave';
            }

            $query->{$method}(
                $relation,
                static function (EloquentBuilder $related) use (
                    $handler,
                    $column,
                    $operator,
                    $value,
                    $overrides,
                ): void {
                    if (array_key_exists($operator, $overrides)) {
                        $overrides[$operator]($related, $column, $value);

                        return;
                    }

                    $handler->apply($related, $column, $operator, $value);
                },
            );
        };
    }

    /**
     * @return array{0: ?string, 1: string}
     */
    private function resolveFilterRelation(EloquentBuilder|QueryBuilder $query, Filter $filter, string $field): array
    {
        $column = Str::afterLast($field, '.');

        if ($filter->relation !== null) {
            return [$filter->relation, $filter->relationColumn ?? $column];
        }

        if (!$query instanceof EloquentBuilder || !str_contains($field, '.')) {
            return [null, $field];
        }

        // table-qualified columns are not relations
        if (!method_exists($query->getModel(), Str::before($field, '.'))) {
            return [null, $field];
        }

        return [Str::beforeLast($field, '.'), $filter->relationColumn ?? $column];
    }
}
