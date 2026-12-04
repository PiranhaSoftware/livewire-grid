<?php

declare(strict_types=1);

namespace Piranha\Grid\Filters;

use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Override;
use Piranha\Grid\Filters\Concerns\ChecksOperators;
use Piranha\Grid\Filters\Concerns\ConvertsToTime;
use Piranha\Grid\Filters\Contracts\BuildsQuery;
use Piranha\Grid\Filters\Contracts\Filterable;
use Piranha\Grid\Filters\Contracts\MatchesValue;

use function __;
use function explode;
use function intdiv;
use function is_array;
use function sprintf;

final class TimeFilter implements BuildsQuery, Filterable, MatchesValue
{
    use ChecksOperators;
    use ConvertsToTime;

    private const string LAST_MINUTE = '23:59';

    #[Override]
    public function apply(EloquentBuilder|QueryBuilder $query, string $field, string $operator, mixed $value): void
    {
        $this->checkOperator($operator);

        if ($operator === 'between') {
            if (!is_array($value)) {
                return;
            }

            $this->applyRange(
                $query,
                $field,
                $this->toNullableTime($value['from'] ?? null),
                $this->toNullableTime($value['to'] ?? null),
            );

            return;
        }

        $time = $this->toNullableTime($value);

        if ($operator === 'from') {
            $this->applyFrom($query, $field, $time);

            return;
        }

        $this->applyTo($query, $field, $time);
    }

    #[Override]
    public function emptyValue(): mixed
    {
        return [];
    }

    #[Override]
    public function filterName(): string
    {
        return 'time';
    }

    #[Override]
    public function matches(mixed $value, string $operator, mixed $expected): bool
    {
        $this->checkOperator($operator);

        $time = $this->toNullableTime($value);

        if ($time === null) {
            return false;
        }

        if ($operator === 'between') {
            if (!is_array($expected)) {
                return false;
            }

            $from = $this->toNullableTime($expected['from'] ?? null);
            $to = $this->toNullableTime($expected['to'] ?? null);

            if ($from !== null && $to !== null && $from > $to) {
                return $time >= $from || $time <= $to;
            }

            return ($from === null || $time >= $from) && ($to === null || $time <= $to);
        }

        $expected = $this->toNullableTime($expected);

        if ($expected === null) {
            return false;
        }

        return $operator === 'from' ? $time >= $expected : $time <= $expected;
    }

    #[Override]
    public function normalise(string $operator, mixed $value): mixed
    {
        $this->checkOperator($operator);

        if (!is_array($value)) {
            return null;
        }

        $from = $this->toNullableTime($value['from'] ?? null);
        $to = $this->toNullableTime($value['to'] ?? null);

        return match ($operator) {
            'from' => $from,
            'until' => $to,
            default => $from === null && $to === null ? null : ['from' => $from, 'to' => $to],
        };
    }

    #[Override]
    public function operators(): array
    {
        // @mago-expect analysis:invalid-return-statement __ returns string|array, but we know it's a string here
        return [
            'between' => __('Between'),
            'from' => __('From'),
            'until' => __('Until'),
        ];
    }

    #[Override]
    public function rules(): array
    {
        return [
            '' => ['nullable', 'array:from,to'],
            'from' => ['nullable', 'date_format:' . $this->timeFormat()],
            'to' => ['nullable', 'date_format:' . $this->timeFormat()],
        ];
    }

    #[Override]
    public function view(): string
    {
        return 'piranha-grid.theme::filters.time';
    }

    #[Override]
    protected function timeFormat(): string
    {
        return 'H:i';
    }

    private function applyFrom(EloquentBuilder|QueryBuilder $query, string $field, ?string $time): void
    {
        if ($time !== null) {
            $query->whereTime($field, '>=', $time . ':00');
        }
    }

    private function applyRange(EloquentBuilder|QueryBuilder $query, string $field, ?string $from, ?string $to): void
    {
        if ($from !== null && $to !== null && $from > $to) {
            $query->where(fn (EloquentBuilder|QueryBuilder $q) => $q
                ->where(fn (EloquentBuilder|QueryBuilder $inner) => $this->applyFrom($inner, $field, $from))
                ->orWhere(fn (EloquentBuilder|QueryBuilder $inner) => $this->applyTo($inner, $field, $to)));

            return;
        }

        $this->applyFrom($query, $field, $from);
        $this->applyTo($query, $field, $to);
    }

    private function applyTo(EloquentBuilder|QueryBuilder $query, string $field, ?string $time): void
    {
        if ($time === null) {
            return;
        }

        if ($time === self::LAST_MINUTE) {
            $query->whereNotNull($field);

            return;
        }

        $query->whereTime($field, '<', $this->nextMinute($time) . ':00');
    }

    private function nextMinute(string $time): string
    {
        // @mago-expect analysis:possibly-undefined-int-array-index so, it'll be null
        [$hours, $minutes] = explode(':', $time);

        $total = ((int) $hours * 60) + (int) $minutes + 1;

        return sprintf('%02d:%02d', intdiv($total, num2: 60), $total % 60);
    }
}
