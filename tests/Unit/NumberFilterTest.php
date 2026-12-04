<?php

declare(strict_types=1);

use Piranha\Grid\Filters\Exceptions\OperatorNotSupportedException;
use Piranha\Grid\Filters\NumberFilter;

describe('number filter matching', function () {
    it('applies each operator', function (mixed $value, string $operator, mixed $expected, bool $result) {
        expect(new NumberFilter()->matches($value, $operator, $expected))->toBe($result);
    })->with([
        'min hit' => [50, 'min', 50, true],
        'min miss' => [49, 'min', 50, false],
        'max hit' => [50, 'max', 50, true],
        'max miss' => [51, 'max', 50, false],
        'between inside' => [5, 'between', ['min' => 1, 'max' => 10], true],
        'between lower edge' => [1, 'between', ['min' => 1, 'max' => 10], true],
        'between upper edge' => [10, 'between', ['min' => 1, 'max' => 10], true],
        'between below' => [0, 'between', ['min' => 1, 'max' => 10], false],
        'between above' => [11, 'between', ['min' => 1, 'max' => 10], false],
        'between open max' => [100, 'between', ['min' => 10, 'max' => null], true],
        'between open min' => [100, 'between', ['min' => null, 'max' => 10], false],
        'between negative' => [-5, 'between', ['min' => -10, 'max' => -1], true],
        'decimals' => [2.5, 'min', 2.25, true],
        'numeric string value' => ['7', 'max', 7, true],
        'between with a non-array' => [5, 'between', 5, false],
    ]);

    it('never matches non-numeric values', function (mixed $value) {
        expect(new NumberFilter()->matches($value, 'min', 1))->toBeFalse();
    })->with([
        'null' => [null],
        'text' => ['abc'],
        'array' => [[1]],
    ]);

    it('never matches a non-numeric expected value', function () {
        expect(new NumberFilter()->matches(5, 'max', 'abc'))->toBeFalse();
    });

    it('rejects operators it does not know', function () {
        new NumberFilter()->matches(1, 'equals', 1);
    })->throws(OperatorNotSupportedException::class, "Operator 'equals' is not supported");
});

describe('number filter normalising', function () {
    it('turns the min and max inputs into numbers', function (string $operator, array $input, mixed $expected) {
        expect(new NumberFilter()->normalise($operator, $input))->toBe($expected);
    })->with([
        'min' => ['min', ['min' => '10'], 10],
        'max' => ['max', ['max' => '2.5'], 2.5],
        'min ignores max' => ['min', ['min' => '1', 'max' => '2'], 1],
        'max ignores min' => ['max', ['min' => '1', 'max' => '2'], 2],
        'between' => ['between', ['min' => '1', 'max' => '2'], ['min' => 1, 'max' => 2]],
        'between open max' => ['between', ['min' => '1', 'max' => ''], ['min' => 1, 'max' => null]],
        'between open min' => ['between', ['min' => '', 'max' => '2'], ['min' => null, 'max' => 2]],
        'zero is a value' => ['min', ['min' => '0'], 0],
        'spaces' => ['min', ['min' => ' 5 '], 5],
    ]);

    it('is inactive without a usable input', function (string $operator, mixed $input) {
        expect(new NumberFilter()->normalise($operator, $input))->toBeNull();
    })->with([
        'min empty' => ['min', ['min' => '']],
        'min missing' => ['min', []],
        'min for the wrong key' => ['min', ['max' => '5']],
        'max empty' => ['max', ['max' => '']],
        'between empty' => ['between', ['min' => '', 'max' => '']],
        'between missing' => ['between', []],
        'not a number' => ['min', ['min' => 'abc']],
        'not an array' => ['min', '5'],
        'null' => ['between', null],
    ]);

    it('rejects operators it does not know', function () {
        new NumberFilter()->normalise('equals', []);
    })->throws(OperatorNotSupportedException::class);
});
