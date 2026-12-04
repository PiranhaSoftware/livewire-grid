<?php

declare(strict_types=1);

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Piranha\Grid\Filters\DateFilter;
use Piranha\Grid\Filters\Exceptions\OperatorNotSupportedException;

describe('date filter', function () {
    it('matches the day of a date or a datetime', function (
        mixed $value,
        string $operator,
        mixed $expected,
        bool $result,
    ) {
        expect(new DateFilter()->matches($value, $operator, $expected))->toBe($result);
    })->with([
        'on, same day' => ['2026-03-10 23:59:59', 'on', '2026-03-10', true],
        'on, other day' => ['2026-03-11 00:00:00', 'on', '2026-03-10', false],
        'on, a date only' => ['2026-03-10', 'on', '2026-03-10', true],
        'on, a Carbon' => [Carbon::parse('2026-03-10 12:00'), 'on', '2026-03-10', true],
        'on, a DateTime' => [new DateTimeImmutable('2026-03-10 12:00'), 'on', '2026-03-10', true],
        'from, the day' => ['2026-03-10 00:00:00', 'from', '2026-03-10', true],
        'from, before' => ['2026-03-09 23:59:59', 'from', '2026-03-10', false],
        'until, the day' => ['2026-03-10 23:59:59', 'until', '2026-03-10', true],
        'until, after' => ['2026-03-11 00:00:00', 'until', '2026-03-10', false],
        'between, inside' => ['2026-03-15', 'between', ['from' => '2026-03-10', 'to' => '2026-03-20'], true],
        'between, first day' => ['2026-03-10 08:00', 'between', ['from' => '2026-03-10', 'to' => '2026-03-20'], true],
        'between, last day' => ['2026-03-20 23:00', 'between', ['from' => '2026-03-10', 'to' => '2026-03-20'], true],
        'between, outside' => ['2026-03-21', 'between', ['from' => '2026-03-10', 'to' => '2026-03-20'], false],
        'between, open ended' => ['2030-01-01', 'between', ['from' => '2026-03-10', 'to' => null], true],
        'between, not a range' => ['2026-03-15', 'between', '2026-03-10', false],
        'null value' => [null, 'on', '2026-03-10', false],
        'not a date' => ['soon', 'on', '2026-03-10', false],
        'no expected day' => ['2026-03-10', 'on', null, false],
        'timestamp' => [Carbon::parse('2026-03-10 12:00')->timestamp, 'on', '2026-03-10', true],
    ]);

    it('rejects operators it does not know', function () {
        new DateFilter()->matches('2026-03-10', 'equals', '2026-03-10');
    })->throws(OperatorNotSupportedException::class, "Operator 'equals' is not supported");

    it('normalises the value for the operator', function (string $operator, mixed $value, mixed $expected) {
        expect(new DateFilter()->normalise($operator, $value))->toBe($expected);
    })->with([
        'between' => [
            'between',
            ['from' => '2026-03-10', 'to' => '2026-03-20'],
            ['from' => '2026-03-10', 'to' => '2026-03-20'],
        ],
        'between, one end' => ['between', ['from' => '2026-03-10', 'to' => ''], ['from' => '2026-03-10', 'to' => null]],
        'between, empty' => ['between', ['from' => '', 'to' => ''], null],
        'from' => ['from', ['from' => '2026-03-10', 'to' => '2026-03-20'], '2026-03-10'],
        'on' => ['on', ['from' => '2026-03-10'], '2026-03-10'],
        'until' => ['until', ['from' => '2026-03-10', 'to' => '2026-03-20'], '2026-03-20'],
        'until, nothing set' => ['until', ['from' => '2026-03-10'], null],
        'not an array' => ['on', '2026-03-10', null],
        'a datetime becomes a day' => ['on', ['from' => '2026-03-10 13:45:00'], '2026-03-10'],
        'not a date' => ['on', ['from' => 'soon'], null],
    ]);

    it('has an empty value that is a list', function () {
        expect(new DateFilter()->emptyValue())->toBeEmpty();
    });

    it('builds a query that includes the whole of the last day', function (
        string $operator,
        mixed $value,
        string $sql,
        array $bindings,
    ) {
        $query = DB::query()->from('users');

        new DateFilter()->apply($query, 'joined', $operator, $value);

        expect($query->toSql())->toBe("select * from \"users\"{$sql}")->and($query->getBindings())->toBe($bindings);
    })->with([
        'on' => ['on', '2026-03-10', ' where "joined" >= ? and "joined" < ?', ['2026-03-10', '2026-03-11']],
        'from' => ['from', '2026-03-10', ' where "joined" >= ?', ['2026-03-10']],
        'until' => ['until', '2026-03-10', ' where "joined" < ?', ['2026-03-11']],
        'until, end of month' => ['until', '2026-03-31', ' where "joined" < ?', ['2026-04-01']],
        'between' => [
            'between',
            ['from' => '2026-03-10', 'to' => '2026-03-20'],
            ' where "joined" >= ? and "joined" < ?',
            ['2026-03-10', '2026-03-21'],
        ],
        'between, one end' => [
            'between',
            ['from' => null, 'to' => '2026-03-20'],
            ' where "joined" < ?',
            ['2026-03-21'],
        ],
        'nothing' => ['between', [], '', []],
        'not a date' => ['on', 'soon', '', []],
    ]);

    it('validates dates as Y-m-d', function () {
        expect(new DateFilter()->rules())
            ->toHaveKeys(['', 'from', 'to'])
            ->and(new DateFilter()->rules()['from'])
            ->toContain('date_format:Y-m-d');
    });
});
