<?php

declare(strict_types=1);

use Piranha\Grid\Filters\NumberFilter;
use Piranha\Grid\Filters\TextFilter;
use Piranha\Grid\Models\Filter;
use Piranha\Grid\Models\Label;
use Piranha\Grid\Tests\Support\BareFilter;

describe('label', function () {
    it('defaults to the text type', function () {
        $label = new Label('Name');

        expect($label->text)
            ->toBe('Name')
            ->and($label->type)
            ->toBe('text')
            ->and($label->getViewPath())
            ->toBe('piranha-grid.theme::labels.text');
    });

    it('rejects unknown types', function () {
        new Label('Name', 'nope');
    })->throws(InvalidArgumentException::class, "Label type 'nope' is not recognized.");

    it('accepts types registered with addType', function () {
        Label::addType('custom', 'my::label');

        expect(new Label('Name', 'custom')->getViewPath())->toBe('my::label');
    });
});

describe('filter', function () {
    it('defaults to the text type with the configured operators', function () {
        $filter = new Filter('Name');

        expect($filter->type)
            ->toBe('text')
            ->and($filter->getViewPath())
            ->toBe('piranha-grid.theme::filters.text')
            ->and(array_keys($filter->operators))
            ->toBe(['contains', 'equals', 'starts_with', 'ends_with']);
    });

    it('translates operator labels', function () {
        expect(new Filter('Name')->operators['contains'])->toBe('Contains');
    });

    it('rejects unknown types', function () {
        new Filter('Name', 'nope');
    })->throws(InvalidArgumentException::class, "Filter type 'nope' is not recognized.");

    it('exposes only a subset of operators', function () {
        $filter = new Filter('Name')
            ->defaultOperator('equals')
            ->onlyOperators('contains', 'starts_with');

        expect(array_keys($filter->operators))
            ->toBe(['contains', 'starts_with'])
            ->and($filter->defaultOperator)
            ->toBeNull();
    });

    it('keeps the default operator when it is still exposed', function () {
        $filter = new Filter('Name')
            ->defaultOperator('equals')
            ->onlyOperators('equals');

        expect($filter->defaultOperator)->toBe('equals');
    });

    it('rejects unknown operators in onlyOperators', function () {
        new Filter('Name')->onlyOperators('nope');
    })->throws(InvalidArgumentException::class, "Operator 'nope' is not available");

    it('rejects an empty onlyOperators', function () {
        new Filter('Name')->onlyOperators();
    })->throws(InvalidArgumentException::class, 'At least one operator');

    it('sets the default operator', function () {
        $filter = new Filter('Name')->defaultOperator('equals');

        expect($filter->defaultOperator)->toBe('equals');
    });

    it('rejects an unknown default operator', function () {
        new Filter('Name')->defaultOperator('nope');
    })->throws(InvalidArgumentException::class, "Operator 'nope' is not available");

    it('accepts a custom default operator after it is added', function () {
        $filter = new Filter('Name')
            ->operator('regex', 'Matches', fn () => true)
            ->defaultOperator('regex');

        expect($filter->defaultOperator)
            ->toBe('regex')
            ->and($filter->operatorHandlers)
            ->toHaveKey('regex');
    });

    it('can add operators fluently', function () {
        $filter = new Filter('Name')->operator('regex', 'Matches');

        expect($filter->operators)
            ->toHaveKey('regex', 'Matches')
            ->and($filter->operators)
            ->toHaveKey('contains');
    });

    it('can define select options', function () {
        $filter = new Filter('Status', 'select')->options(['a' => 'A']);

        expect($filter->options)
            ->toBe(['a' => 'A'])
            ->and($filter->getViewPath())
            ->toBe('piranha-grid.theme::filters.select')
            ->and(array_keys($filter->operators))
            ->toBe(['equals']);
    });

    it('has between, min and max operators for the number type', function () {
        $filter = new Filter('Score', 'number');

        expect(array_keys($filter->operators))
            ->toBe(['between', 'min', 'max'])
            ->and($filter->getViewPath())
            ->toBe('piranha-grid.theme::filters.number');
    });

    it('has no operators when its type offers none', function () {
        Filter::addType('custom', BareFilter::class);

        expect(new Filter('Name', 'custom')->operators)->toBeEmpty();
    });

    it('uses the default view of its type', function () {
        Filter::addType('custom', BareFilter::class);

        expect(new Filter('Name', 'custom')->getViewPath())->toBe('piranha-grid.theme::filters.text');
    });

    it('can override the view of its type', function () {
        $filter = new Filter('Name')->view('my::filter');

        expect($filter->getViewPath())->toBe('my::filter');
    });

    it('resolves the handler of its type', function () {
        expect(new Filter('Name')->handler())
            ->toBeInstanceOf(TextFilter::class)
            ->and(new Filter('Score', 'number')->handler())
            ->toBeInstanceOf(NumberFilter::class);
    });

    it('rejects types that are not filter types', function () {
        Filter::addType('custom', stdClass::class);

        new Filter('Name', 'custom');
    })->throws(InvalidArgumentException::class, 'must implement');

    it('does not hold its handler when serialized', function () {
        $filter = new Filter('Name');
        $filter->handler();

        expect($filter->toArray())->not->toHaveKey('handler');
    });
});
