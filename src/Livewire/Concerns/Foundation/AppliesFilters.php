<?php

declare(strict_types=1);

namespace Piranha\Grid\Livewire\Concerns\Foundation;

use Illuminate\Support\Collection;
use InvalidArgumentException;
use Piranha\Grid\Filters\Contracts\MatchesValue;
use UnexpectedValueException;

use function array_all;
use function array_any;
use function array_diff_key;
use function array_key_exists;
use function array_keys;

/**
 * Filters a collection.
 *
 * @internal
 */
trait AppliesFilters
{
    use LooksUpFilters;

    abstract protected function getColumnValue(mixed $row, string $field): mixed;

    /**
     * @return array<string, array{mode: string, rows: list<array{operator: string, value: mixed}>}>
     */
    abstract protected function getFilters(): array;

    /**
     * @param Collection<array-key, mixed> $collection
     *
     * @return Collection<array-key, mixed>
     */
    final protected function applyFilters(Collection $collection): Collection
    {
        $filters = $this->getFilters();

        if ($filters === []) {
            return $collection;
        }

        $matchers = [];

        foreach (array_keys($filters) as $field) {
            $matchers[$field] = $this->getFilterMatcher($field);
        }

        $overrides = [];

        foreach (array_keys($filters) as $field) {
            $overrides[$field] = $this->getFilterDefinition($field)->operatorHandlers;
        }

        return $collection->filter(function (mixed $row) use ($filters, $matchers, $overrides): bool {
            foreach ($filters as $field => $group) {
                // @mago-expect analysis:mixed-assignment
                $value = $this->getColumnValue($row, $field);

                if (!array_key_exists($field, $matchers)) {
                    throw new UnexpectedValueException("No matcher found for filter '{$field}'.");
                }

                $matcher = $matchers[$field];
                $custom = $overrides[$field] ?? [];

                /** @param array{operator: string, value: mixed} $filter */
                $matches = static fn (array $filter): bool => array_key_exists($filter['operator'], $custom)
                    // @mago-expect analysis:mixed-operand
                    ? (bool) $custom[$filter['operator']]($value, $field, $filter['value'])
                    : $matcher?->matches($value, $filter['operator'], $filter['value']) ?? false;

                $passes = $group['mode'] === 'or'
                    ? array_any($group['rows'], $matches)
                    : array_all($group['rows'], $matches);

                if (!$passes) {
                    return false;
                }
            }

            return true;
        });
    }

    private function getFilterMatcher(string $field): ?MatchesValue
    {
        $filter = $this->getFilterDefinition($field);
        $handler = $filter->handler();

        if (!$handler instanceof MatchesValue) {
            // every operator must then be covered by a custom handler
            if (
                $filter->operatorHandlers !== []
                && array_diff_key($filter->operators, $filter->operatorHandlers) === []
            ) {
                return null;
            }

            throw new InvalidArgumentException(
                "The '{$filter->type}' filter type cannot filter in-memory data. "
                . $handler::class
                . ' must implement '
                . MatchesValue::class
                . '.',
            );
        }

        return $handler;
    }
}
