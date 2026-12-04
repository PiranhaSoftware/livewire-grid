<?php

declare(strict_types=1);

namespace Piranha\Grid\Filters;

use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Override;
use Piranha\Grid\Filters\Concerns\ChecksOperators;
use Piranha\Grid\Filters\Concerns\ConvertsToString;
use Piranha\Grid\Filters\Contracts\BuildsQuery;
use Piranha\Grid\Filters\Contracts\MatchesValue;

use function __;

final class SelectFilter extends StringFilter implements BuildsQuery, MatchesValue
{
    use ChecksOperators;
    use ConvertsToString;

    #[Override]
    public function apply(EloquentBuilder|QueryBuilder $query, string $field, string $operator, mixed $value): void
    {
        $this->checkOperator($operator);

        $query->where($field, '=', $value);
    }

    #[Override]
    public function filterName(): string
    {
        return 'select';
    }

    #[Override]
    public function matches(mixed $value, string $operator, mixed $expected): bool
    {
        $this->checkOperator($operator);

        $value = $this->toNullableString($value);
        $expected = $this->toNullableString($expected);

        if ($value === null || $expected === null) {
            return false;
        }

        return $value === $expected;
    }

    #[Override]
    public function operators(): array
    {
        // @mago-expect analysis:invalid-return-statement __ returns string|array, but we know it's a string here
        return ['equals' => __('Equals')];
    }

    #[Override]
    public function view(): string
    {
        return 'piranha-grid.theme::filters.select';
    }
}
