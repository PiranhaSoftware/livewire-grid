<?php

declare(strict_types=1);

use Illuminate\Support\Str;
use Piranha\Grid\Filters\Exceptions\OperatorNotSupportedException;
use Piranha\Grid\Filters\TextFilter;

describe('operators', function () {
    it('applies each operator', function (string $operator, string $expected, bool $result) {
        expect(new TextFilter()->matches('Alice Archer', $operator, $expected))->toBe($result);
    })->with([
        'contains hit' => ['contains', 'ice A', true],
        'contains miss' => ['contains', 'bob', false],
        'equals hit' => ['equals', 'Alice Archer', true],
        'equals partial' => ['equals', 'Alice', false],
        'starts_with hit' => ['starts_with', 'Alice', true],
        'starts_with miss' => ['starts_with', 'Archer', false],
        'ends_with hit' => ['ends_with', 'Archer', true],
        'ends_with miss' => ['ends_with', 'Alice', false],
    ]);

    it('rejects operators it does not know', function () {
        new TextFilter()->matches('Alice', 'regex', 'A.*');
    })->throws(OperatorNotSupportedException::class, "Operator 'regex' is not supported");

    it('rejects unknown operators even when the value is null', function () {
        new TextFilter()->matches(null, 'regex', 'A.*');
    })->throws(OperatorNotSupportedException::class, "Operator 'regex' is not supported");
});

describe('case', function () {
    it('ignores case', function (string $operator) {
        expect(new TextFilter()->matches('Alice Archer', $operator, 'ALICE ARCHER'))->toBeTrue();
    })->with(['contains', 'equals', 'starts_with', 'ends_with']);

    it('ignores case in multibyte strings', function () {
        expect(new TextFilter()->matches('Émile', 'equals', 'émile'))->toBeTrue();
    });
});

describe('values', function () {
    it('matches numbers as text', function () {
        expect(new TextFilter()->matches(34, 'equals', '34'))
            ->toBeTrue()
            ->and(new TextFilter()->matches(34, 'contains', '4'))
            ->toBeTrue()
            ->and(new TextFilter()->matches(3.5, 'contains', '.5'))
            ->toBeTrue();
    });

    it('matches stringable objects', function () {
        expect(new TextFilter()->matches(Str::of('Alice'), 'equals', 'alice'))->toBeTrue();
    });

    it('never matches null', function (string $operator) {
        expect(new TextFilter()->matches(null, $operator, 'x'))->toBeFalse();
    })->with(['contains', 'equals', 'starts_with', 'ends_with']);

    it('never matches values that have no text form', function (mixed $value) {
        expect(new TextFilter()->matches($value, 'contains', 'a'))->toBeFalse();
    })->with([
        'array' => [['a']],
        'object' => [new stdClass()],
    ]);
});
