<?php

declare(strict_types=1);

namespace Piranha\Grid\Livewire\Concerns\Foundation;

use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use InvalidArgumentException;
use Piranha\Grid\Models\Column;
use Piranha\Grid\Models\Filter;

use function array_keys;
use function is_string;

/**
 * @internal
 */
trait LooksUpFilters
{
    use HandlesDotNotationFields;

    /**
     * @return Collection<string, Column>
     */
    abstract protected function getColumns(): Collection;

    private function getFilterColumn(string $field): Column
    {
        $field = $this->revertDotNotation($field);

        $column = $this->getColumns()->first(
            static fn (Column $column): bool => $column->field === $field && $column->filter !== null,
        );

        if ($column === null) {
            throw new InvalidArgumentException("No filter found for column '{$field}'.");
        }

        return $column;
    }

    private function getFilterDefinition(string $field): Filter
    {
        $filter = $this->getFilterColumn($field)->filter;

        if ($filter === null) {
            throw new InvalidArgumentException("No filter found for column '{$field}'.");
        }

        return $filter;
    }

    private function getFilterOperator(string $field): string
    {
        $filter = $this->getFilterDefinition($field);

        $operator = $filter->defaultOperator ?? Arr::first(array_keys($filter->operators));

        if ($operator === null) {
            throw new InvalidArgumentException("The filter for column '{$field}' has no operators.");
        }

        return $operator;
    }

    /**
     * @param array<array-key, mixed> $row
     *
     * @return array{operator: string, value: mixed}|null
     */
    private function normaliseFilterRow(string $field, array $row): ?array
    {
        // @mago-expect analysis:mixed-assignment
        $operator = $row['operator'] ?? $this->getFilterOperator($field);

        if (!is_string($operator)) {
            return null;
        }

        // @mago-expect analysis:mixed-assignment
        $value = $this
            ->getFilterDefinition($field)
            ->handler()
            ->normalise($operator, $row['value'] ?? null);

        return $value === null ? null : ['operator' => $operator, 'value' => $value];
    }
}
