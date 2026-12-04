<?php

declare(strict_types=1);

use Piranha\Grid\Filters\BooleanFilter;
use Piranha\Grid\Filters\Exceptions\OperatorNotSupportedException;

describe('boolean filter matching', function () {
    it('compares against the expected boolean', function (mixed $value, bool $expected, bool $result) {
        expect(new BooleanFilter()->matches($value, 'equals', $expected))->toBe($result);
    })->with([
        'true is true' => [true, true, true],
        'true is not false' => [true, false, false],
        'false is false' => [false, false, true],
        'false is not true' => [false, true, false],
        'one is true' => [1, true, true],
        'zero is false' => [0, false, true],
        'any non-zero number is true' => [5, true, true],
        'float zero is false' => [0.0, false, true],
        'string one is true' => ['1', true, true],
        'string zero is false' => ['0', false, true],
        'string true is true' => ['true', true, true],
        'string false is false' => ['false', false, true],
        'string yes is true' => ['yes', true, true],
        'string no is false' => ['no', false, true],
        'string on is true' => ['on', true, true],
        'empty string is false' => ['', false, true],
    ]);

    it('never matches values that are not recognisably true or false', function (mixed $value) {
        expect(new BooleanFilter()->matches($value, 'equals', true))
            ->toBeFalse()
            ->and(new BooleanFilter()->matches($value, 'equals', false))
            ->toBeFalse();
    })->with([
        'null' => [null],
        'array' => [[1]],
        'object' => [new stdClass()],
        'text' => ['maybe'],
    ]);

    it('never matches a non-boolean expected value', function () {
        expect(new BooleanFilter()->matches(true, 'equals', 'yes'))->toBeFalse();
    });

    it('rejects operators it does not know', function () {
        new BooleanFilter()->matches(true, 'contains', true);
    })->throws(OperatorNotSupportedException::class, "Operator 'contains' is not supported");
});

describe('boolean filter normalising', function () {
    it('turns the input into a boolean', function (mixed $input, bool $expected) {
        expect(new BooleanFilter()->normalise('equals', $input))->toBe($expected);
    })->with([
        'string one' => ['1', true],
        'string zero' => ['0', false],
        'string true' => ['true', true],
        'string false' => ['false', false],
        'upper case' => ['TRUE', true],
        'bool true' => [true, true],
        'bool false' => [false, false],
        'int one' => [1, true],
        'int zero' => [0, false],
    ]);

    it('is inactive without a usable input', function (mixed $input) {
        expect(new BooleanFilter()->normalise('equals', $input))->toBeNull();
    })->with([
        'empty' => [''],
        'null' => [null],
        'text' => ['maybe'],
        'other number' => [2],
        'array' => [['1']],
    ]);

    it('offers an equals operator and a select view', function () {
        expect(array_keys(new BooleanFilter()->operators()))
            ->toBe(['equals'])
            ->and(new BooleanFilter()->view())
            ->toBe('piranha-grid.theme::filters.boolean');
    });
});
