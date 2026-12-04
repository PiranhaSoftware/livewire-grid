<?php

declare(strict_types=1);

namespace Piranha\Grid\Filters;

use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Override;
use Piranha\Grid\Filters\Concerns\ChecksOperators;
use Piranha\Grid\Filters\Concerns\ConvertsToBool;
use Piranha\Grid\Filters\Contracts\BuildsQuery;
use Piranha\Grid\Filters\Contracts\MatchesValue;

use function __;
use function is_bool;
use function is_int;
use function is_string;
use function mb_strtolower;

final class BooleanFilter extends StringFilter implements BuildsQuery, MatchesValue
{
    use ChecksOperators;
    use ConvertsToBool;

    #[Override]
    public function apply(EloquentBuilder|QueryBuilder $query, string $field, string $operator, mixed $value): void
    {
        $this->checkOperator($operator);

        $query->where($field, '=', $value);
    }

    #[Override]
    public function filterName(): string
    {
        return 'boolean';
    }

    #[Override]
    public function matches(mixed $value, string $operator, mixed $expected): bool
    {
        $this->checkOperator($operator);

        if (!is_bool($expected)) {
            return false;
        }

        $value = $this->toNullableBool($value);

        return $value !== null && $value === $expected;
    }

    #[Override]
    public function normalise(string $operator, mixed $value): mixed
    {
        if (is_bool($value)) {
            return $value;
        }

        if (is_int($value)) {
            return match ($value) {
                1 => true,
                0 => false,
                default => null,
            };
        }

        if (!is_string($value)) {
            return null;
        }

        return match (mb_strtolower($value)) {
            '1', 'true' => true,
            '0', 'false' => false,
            default => null,
        };
    }

    #[Override]
    public function operators(): array
    {
        // @mago-expect analysis:invalid-return-statement __ returns string|array, but we know it's a string here
        return ['equals' => __('Is')];
    }

    #[Override]
    public function rules(): array
    {
        return ['' => ['nullable', 'in:0,1,true,false']];
    }

    #[Override]
    public function view(): string
    {
        return 'piranha-grid.theme::filters.boolean';
    }
}
