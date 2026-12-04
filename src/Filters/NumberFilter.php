<?php

declare(strict_types=1);

namespace Piranha\Grid\Filters;

use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Override;
use Piranha\Grid\Filters\Concerns\ChecksOperators;
use Piranha\Grid\Filters\Concerns\ConvertsToNumber;
use Piranha\Grid\Filters\Contracts\BuildsQuery;
use Piranha\Grid\Filters\Contracts\Filterable;
use Piranha\Grid\Filters\Contracts\MatchesValue;

use function __;
use function is_array;

final class NumberFilter implements BuildsQuery, Filterable, MatchesValue
{
    use ChecksOperators;
    use ConvertsToNumber;

    #[Override]
    public function apply(EloquentBuilder|QueryBuilder $query, string $field, string $operator, mixed $value): void
    {
        $this->checkOperator($operator);

        if ($operator === 'min') {
            $query->where($field, '>=', $value);

            return;
        }

        if ($operator === 'max') {
            $query->where($field, '<=', $value);

            return;
        }

        if (!is_array($value)) {
            return;
        }

        if (($value['min'] ?? null) !== null) {
            $query->where($field, '>=', $value['min']);
        }

        if (($value['max'] ?? null) !== null) {
            $query->where($field, '<=', $value['max']);
        }
    }

    #[Override]
    public function emptyValue(): mixed
    {
        return [];
    }

    #[Override]
    public function filterName(): string
    {
        return 'number';
    }

    #[Override]
    public function matches(mixed $value, string $operator, mixed $expected): bool
    {
        $this->checkOperator($operator);

        $value = $this->toNumber($value);

        if ($value === null) {
            return false;
        }

        if ($operator === 'between') {
            if (!is_array($expected)) {
                return false;
            }

            $min = $this->toNumber($expected['min'] ?? null);
            $max = $this->toNumber($expected['max'] ?? null);

            return ($min === null || $value >= $min) && ($max === null || $value <= $max);
        }

        $expected = $this->toNumber($expected);

        if ($expected === null) {
            return false;
        }

        return $operator === 'min' ? $value >= $expected : $value <= $expected;
    }

    #[Override]
    public function normalise(string $operator, mixed $value): mixed
    {
        $this->checkOperator($operator);

        if (!is_array($value)) {
            return null;
        }

        $min = $this->toNumber($value['min'] ?? null);
        $max = $this->toNumber($value['max'] ?? null);

        return match ($operator) {
            'min' => $min,
            'max' => $max,
            default => $min === null && $max === null ? null : ['min' => $min, 'max' => $max],
        };
    }

    #[Override]
    public function operators(): array
    {
        // @mago-expect analysis:invalid-return-statement __ returns string|array, but we know it's a string here
        return [
            'between' => __('Between'),
            'min' => __('Min'),
            'max' => __('Max'),
        ];
    }

    #[Override]
    public function rules(): array
    {
        return [
            '' => ['nullable', 'array:min,max'],
            'min' => ['nullable', 'numeric'],
            'max' => ['nullable', 'numeric'],
        ];
    }

    #[Override]
    public function view(): string
    {
        return 'piranha-grid.theme::filters.number';
    }
}
