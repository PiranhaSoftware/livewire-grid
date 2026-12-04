<?php

declare(strict_types=1);

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Piranha\Grid\Filters\Exceptions\OperatorNotSupportedException;
use Piranha\Grid\Filters\TimeFilter;

describe('time filter', function () {
    it('matches the time of day', function (mixed $value, string $operator, mixed $expected, bool $result) {
        expect(new TimeFilter()->matches($value, $operator, $expected))->toBe($result);
    })->with([
        'from, the time' => ['10:30:00', 'from', '10:30', true],
        'from, a minute before' => ['10:29:59', 'from', '10:30', false],
        'until, the time' => ['10:30:00', 'until', '10:30', true],
        'until, any second in the minute' => ['10:30:59', 'until', '10:30', true],
        'until, the next minute' => ['10:31:00', 'until', '10:30', false],
        'a datetime uses its time' => ['2026-03-10 10:30:45', 'until', '10:30', true],
        'a Carbon' => [Carbon::parse('2026-03-10 10:30:45'), 'from', '10:30', true],
        'a DateTime' => [new DateTimeImmutable('2026-03-10 08:00:00'), 'until', '09:00', true],
        'a date has no time' => ['2026-03-10', 'from', '00:00', false],
        'between, inside' => ['12:00', 'between', ['from' => '10:00', 'to' => '14:00'], true],
        'between, first minute' => ['10:00:00', 'between', ['from' => '10:00', 'to' => '14:00'], true],
        'between, last minute' => ['14:00:59', 'between', ['from' => '10:00', 'to' => '14:00'], true],
        'between, outside' => ['14:01:00', 'between', ['from' => '10:00', 'to' => '14:00'], false],
        'between, open ended' => ['23:00', 'between', ['from' => '10:00', 'to' => null], true],
        'between, not a range' => ['12:00', 'between', '10:00', false],
        'over midnight, evening' => ['23:30', 'between', ['from' => '22:00', 'to' => '02:00'], true],
        'over midnight, morning' => ['01:15', 'between', ['from' => '22:00', 'to' => '02:00'], true],
        'over midnight, outside' => ['12:00', 'between', ['from' => '22:00', 'to' => '02:00'], false],
        'single digit hour' => ['9:05', 'from', '09:00', true],
        'midnight' => ['00:00:00', 'until', '00:00', true],
        'last minute' => ['23:59:59', 'from', '23:59', true],
        'null value' => [null, 'from', '10:00', false],
        'not a time' => ['soon', 'from', '10:00', false],
        'an hour out of range' => ['25:00', 'from', '10:00', false],
        'a minute out of range' => ['10:75', 'from', '10:00', false],
        'a number' => [1030, 'from', '10:00', false],
        'no expected time' => ['10:00', 'from', null, false],
    ]);

    it('rejects operators it does not know', function () {
        new TimeFilter()->matches('10:00', 'on', '10:00');
    })->throws(OperatorNotSupportedException::class, "Operator 'on' is not supported");

    it('normalises the value for the operator', function (string $operator, mixed $value, mixed $expected) {
        expect(new TimeFilter()->normalise($operator, $value))->toBe($expected);
    })->with([
        'between' => ['between', ['from' => '10:00', 'to' => '14:30'], ['from' => '10:00', 'to' => '14:30']],
        'between, one end' => ['between', ['from' => '10:00', 'to' => ''], ['from' => '10:00', 'to' => null]],
        'between, empty' => ['between', ['from' => '', 'to' => ''], null],
        'from' => ['from', ['from' => '10:00', 'to' => '14:30'], '10:00'],
        'until' => ['until', ['from' => '10:00', 'to' => '14:30'], '14:30'],
        'until, nothing set' => ['until', ['from' => '10:00'], null],
        'seconds are dropped' => ['from', ['from' => '10:00:45'], '10:00'],
        'a datetime becomes a time' => ['from', ['from' => '2026-03-10 13:45:00'], '13:45'],
        'single digit hour' => ['from', ['from' => '9:05'], '09:05'],
        'not an array' => ['from', '10:00', null],
        'not a time' => ['from', ['from' => 'soon'], null],
    ]);

    it('has an empty value that is a list', function () {
        expect(new TimeFilter()->emptyValue())->toBeEmpty();
    });

    it('builds a query that includes the whole of the last minute', function (
        string $operator,
        mixed $value,
        array $bindings,
    ) {
        $query = DB::query()->from('shifts');

        new TimeFilter()->apply($query, 'starts', $operator, $value);

        expect($query->getBindings())->toBe($bindings);
    })->with([
        'from' => ['from', '10:30', ['10:30:00']],
        'until' => ['until', '10:30', ['10:31:00']],
        'until, end of the hour' => ['until', '10:59', ['11:00:00']],
        'until, the last minute of the day' => ['until', '23:59', []],
        'between' => ['between', ['from' => '10:00', 'to' => '14:30'], ['10:00:00', '14:31:00']],
        'between, one end' => ['between', ['from' => null, 'to' => '14:30'], ['14:31:00']],
        'over midnight' => ['between', ['from' => '22:00', 'to' => '02:00'], ['22:00:00', '02:01:00']],
        'nothing' => ['between', [], []],
        'not a time' => ['from', 'soon', []],
    ]);

    it('groups a range over midnight so it cannot widen other conditions', function () {
        $query = DB::query()->from('shifts')->where('active', true);

        new TimeFilter()->apply($query, 'starts', 'between', ['from' => '22:00', 'to' => '02:00']);

        expect($query->toSql())->toContain('"active" = ? and ((')->toContain(') or (');
    });

    it('validates times as H:i', function () {
        expect(new TimeFilter()->rules())
            ->toHaveKeys(['', 'from', 'to'])
            ->and(new TimeFilter()->rules()['from'])
            ->toContain('date_format:H:i');
    });
});
