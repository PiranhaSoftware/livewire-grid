<?php

declare(strict_types=1);

use Piranha\Grid\Filters\Exceptions\OperatorNotSupportedException;
use Piranha\Grid\Filters\MultiSelectFilter;

describe('multiselect filter', function () {
    it('matches any selected value with in', function (mixed $value, mixed $expected, bool $result) {
        expect(new MultiSelectFilter()->matches($value, 'in', $expected))->toBe($result);
    })->with([
        'one of' => ['active', ['active', 'pending'], true],
        'none of' => ['suspended', ['active', 'pending'], false],
        'case sensitive' => ['Active', ['active'], false],
        'number' => [1, ['1', '2'], true],
        'null' => [null, ['a'], false],
        'list with a match' => [['admin', 'editor'], ['editor'], true],
        'list without a match' => [['admin'], ['editor'], false],
        'empty selection' => ['a', [], false],
        'not a list' => ['a', 'a', false],
    ]);

    it('inverts the match with not_in', function (mixed $value, array $expected, bool $result) {
        expect(new MultiSelectFilter()->matches($value, 'not_in', $expected))->toBe($result);
    })->with([
        'one of' => ['active', ['active', 'pending'], false],
        'none of' => ['suspended', ['active', 'pending'], true],
        'null' => [null, ['a'], true],
        'list with a match' => [['admin', 'editor'], ['editor'], false],
        'list without a match' => [['admin'], ['editor'], true],
    ]);

    it('rejects operators it does not know', function () {
        new MultiSelectFilter()->matches('a', 'equals', ['a']);
    })->throws(OperatorNotSupportedException::class, "Operator 'equals' is not supported");

    it('is inactive when nothing is selected', function (mixed $value) {
        expect(new MultiSelectFilter()->normalise('in', $value))->toBeNull();
    })->with([
        'empty list' => [[]],
        'blank values' => [['', null]],
        'null' => [null],
        'empty string' => [''],
        'nested lists' => [[['a']]],
    ]);

    it('normalises to a unique list of strings', function () {
        expect(new MultiSelectFilter()->normalise('in', ['a', 'b', 'a', 2, '']))
            ->toBe(['a', 'b', '2'])
            ->and(new MultiSelectFilter()->normalise('in', 'a'))
            ->toBe(['a']);
    });

    it('starts empty', function () {
        expect(new MultiSelectFilter()->emptyValue())->toBeEmpty();
    });
});
