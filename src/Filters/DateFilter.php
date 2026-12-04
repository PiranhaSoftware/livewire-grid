<?php

declare(strict_types=1);

namespace Piranha\Grid\Filters;

use Carbon\CarbonImmutable;
use Closure;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Query\Builder as QueryBuilder;
use InvalidArgumentException;
use Override;
use Piranha\Grid\Filters\Concerns\AcceptsParameters;
use Piranha\Grid\Filters\Concerns\ChecksOperators;
use Piranha\Grid\Filters\Concerns\ConvertsToDate;
use Piranha\Grid\Filters\Contracts\AcceptsParams;
use Piranha\Grid\Filters\Contracts\BuildsQuery;
use Piranha\Grid\Filters\Contracts\Filterable;
use Piranha\Grid\Filters\Contracts\MatchesValue;

use function __;
use function array_is_list;
use function array_unique;
use function array_values;
use function count;
use function in_array;
use function is_array;
use function is_int;
use function is_string;
use function trim;

final class DateFilter implements AcceptsParams, BuildsQuery, Filterable, MatchesValue
{
    use AcceptsParameters;
    use ChecksOperators;
    use ConvertsToDate;

    private const string FORMAT = 'Y-m-d';

    #[Override]
    public function apply(EloquentBuilder|QueryBuilder $query, string $field, string $operator, mixed $value): void
    {
        $this->checkOperator($operator);

        if ($operator === 'between') {
            if (!is_array($value)) {
                return;
            }

            $this->applyFrom($query, $field, $this->toNullableDay($value['from'] ?? null));
            $this->applyTo($query, $field, $this->toNullableDay($value['to'] ?? null));

            return;
        }

        $day = $this->toNullableDay($value);

        match ($operator) {
            'from' => $this->applyFrom($query, $field, $day),
            'until' => $this->applyTo($query, $field, $day),
            default => $this->applyOn($query, $field, $day),
        };
    }

    /**
     * @return array{min: ?string, max: ?string, weekdays: ?list<int>}
     *
     * @mago-ignore analysis:all see checkParams()
     */
    #[Override]
    public function constraints(): array
    {
        $weekdays = $this->param('weekdays');

        return [
            'min' => $this->resolveLimit($this->param('min')),
            'max' => $this->resolveLimit($this->param('max')),
            'weekdays' => is_array($weekdays) ? array_values($weekdays) : null,
        ];
    }

    #[Override]
    public function emptyValue(): mixed
    {
        return [];
    }

    #[Override]
    public function filterName(): string
    {
        return 'date';
    }

    #[Override]
    public function matches(mixed $value, string $operator, mixed $expected): bool
    {
        $this->checkOperator($operator);

        $day = $this->toNullableDay($value);

        if ($day === null) {
            return false;
        }

        if ($operator === 'between') {
            if (!is_array($expected)) {
                return false;
            }

            $from = $this->toNullableDay($expected['from'] ?? null);
            $to = $this->toNullableDay($expected['to'] ?? null);

            return ($from === null || $day >= $from) && ($to === null || $day <= $to);
        }

        $expected = $this->toNullableDay($expected);

        if ($expected === null) {
            return false;
        }

        return match ($operator) {
            'from' => $day >= $expected,
            'until' => $day <= $expected,
            default => $day === $expected,
        };
    }

    #[Override]
    public function normalise(string $operator, mixed $value): mixed
    {
        $this->checkOperator($operator);

        if (!is_array($value)) {
            return null;
        }

        $from = $this->limited($this->toNullableDay($value['from'] ?? null));
        $to = $this->limited($this->toNullableDay($value['to'] ?? null));

        return match ($operator) {
            'from', 'on' => $from,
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
            'on' => __('On'),
            'from' => __('From'),
            'until' => __('Until'),
        ];
    }

    #[Override]
    public function rules(): array
    {
        $day = ['nullable', 'date_format:' . $this->dateFormat()];
        $constraints = $this->constraints();

        if ($constraints['min'] !== null) {
            $day[] = 'after_or_equal:' . $constraints['min'];
        }

        if ($constraints['max'] !== null) {
            $day[] = 'before_or_equal:' . $constraints['max'];
        }

        $weekdays = $constraints['weekdays'];

        if (is_array($weekdays)) {
            // @mago-expect analysis:unused-parameter $attribute
            $day[] = function (string $attribute, mixed $value, Closure $fail) use ($weekdays): void {
                if (!is_string($value) || $value === '') {
                    return;
                }

                try {
                    $date = CarbonImmutable::createFromFormat($this->dateFormat(), $value);
                } catch (InvalidArgumentException) {
                    return; // the date_format validator has this
                }

                if (!$date instanceof CarbonImmutable) {
                    return;
                }

                if (!in_array($date->dayOfWeekIso, $weekdays, strict: true)) {
                    $fail(__('The :attribute field must be a day that is available.'));
                }
            };
        }

        return [
            '' => ['nullable', 'array:from,to'],
            'from' => $day,
            'to' => $day,
        ];
    }

    #[Override]
    public function view(): string
    {
        return 'piranha-grid.theme::filters.date';
    }

    /**
     * @param array<string, mixed> $params
     */
    #[Override]
    protected function checkParams(array $params): void
    {
        foreach (['min', 'max'] as $name) {
            if (($params[$name] ?? null) !== null && $this->resolveLimit($params[$name]) === null) {
                throw new InvalidArgumentException(
                    "The date filter's '{$name}' param must be a date, such as '2026-03-10' or 'today'.",
                );
            }
        }

        $min = $this->resolveLimit($params['min'] ?? null);
        $max = $this->resolveLimit($params['max'] ?? null);

        if ($min !== null && $max !== null && $min > $max) {
            throw new InvalidArgumentException("The date filter's 'min' param ({$min}) is after its 'max' ({$max}).");
        }

        // @mago-expect analysis:mixed-assignment
        $weekdays = $params['weekdays'] ?? null;

        if ($weekdays === null) {
            return;
        }

        if (!is_array($weekdays) || !array_is_list($weekdays) || $weekdays === []) {
            throw new InvalidArgumentException(
                "The date filter's 'weekdays' param must be a list of days, where 1 is Monday and 7 is Sunday.",
            );
        }

        // @mago-expect analysis:mixed-assignment
        foreach ($weekdays as $weekday) {
            if (!is_int($weekday) || $weekday < 1 || $weekday > 7) {
                throw new InvalidArgumentException(
                    "The date filter's 'weekdays' param must only have the numbers 1 (Monday) to 7 (Sunday).",
                );
            }
        }

        if (count(array_unique($weekdays)) !== count($weekdays)) {
            throw new InvalidArgumentException("The date filter's 'weekdays' param has a day more than once.");
        }
    }

    #[Override]
    protected function dateFormat(): string
    {
        return 'Y-m-d';
    }

    /**
     * @return list<string>
     */
    #[Override]
    protected function paramNames(): array
    {
        return ['min', 'max', 'weekdays'];
    }

    private function applyFrom(EloquentBuilder|QueryBuilder $query, string $field, ?string $day): void
    {
        if ($day !== null) {
            $query->where($field, '>=', $day);
        }
    }

    private function applyOn(EloquentBuilder|QueryBuilder $query, string $field, ?string $day): void
    {
        $this->applyFrom($query, $field, $day);
        $this->applyTo($query, $field, $day);
    }

    private function applyTo(EloquentBuilder|QueryBuilder $query, string $field, ?string $day): void
    {
        if ($day !== null) {
            $query->where($field, '<', CarbonImmutable::parse($day)->addDay()->format($this->dateFormat()));
        }
    }

    private function limited(?string $day): ?string
    {
        if ($day === null) {
            return null;
        }

        $constraints = $this->constraints();

        if ($constraints['min'] !== null && $day < $constraints['min']) {
            return null;
        }

        if ($constraints['max'] !== null && $day > $constraints['max']) {
            return null;
        }

        $weekdays = $constraints['weekdays'];

        if (is_array($weekdays) && !in_array(CarbonImmutable::parse($day)->dayOfWeekIso, $weekdays, strict: true)) {
            return null;
        }

        return $day;
    }

    private function resolveLimit(mixed $limit): ?string
    {
        if ($limit instanceof DateTimeInterface) {
            return CarbonImmutable::instance($limit)->format($this->dateFormat());
        }

        if (!is_string($limit) || trim($limit) === '') {
            return null;
        }

        try {
            return CarbonImmutable::parse($limit)->format($this->dateFormat());
        } catch (InvalidArgumentException) {
            return null;
        }
    }
}
