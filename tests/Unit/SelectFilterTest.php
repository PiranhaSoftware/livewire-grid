<?php

declare(strict_types=1);

use Piranha\Grid\Filters\Exceptions\OperatorNotSupportedException;
use Piranha\Grid\Filters\SelectFilter;

describe('select filter', function () {
    it('matches exactly', function (mixed $value, string $expected, bool $result) {
        expect(new SelectFilter()->matches($value, 'equals', $expected))->toBe($result);
    })->with([
        'same' => ['active', 'active', true],
        'different' => ['active', 'pending', false],
        'case sensitive' => ['active', 'Active', false],
        'partial' => ['active', 'act', false],
        'number' => [1, '1', true],
        'null' => [null, 'x', false],
        'array' => [['a'], 'a', false],
    ]);

    it('rejects operators it does not know', function () {
        new SelectFilter()->matches('a', 'contains', 'a');
    })->throws(OperatorNotSupportedException::class, "Operator 'contains' is not supported");

    it('is inactive when empty', function () {
        expect(new SelectFilter()->normalise('equals', ''))
            ->toBeNull()
            ->and(new SelectFilter()->normalise('equals', 'a'))
            ->toBe('a');
    });
});
