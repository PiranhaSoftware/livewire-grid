<?php

declare(strict_types=1);

use Piranha\Grid\Models\Column;
use Piranha\Grid\Models\Filter;
use Piranha\Grid\Models\Label;

describe('construction', function () {
    it('defaults the field to the name and its type to text', function () {
        $column = new Column('name', 'Name');

        expect($column->name)
            ->toBe('name')
            ->and($column->field)
            ->toBe('name')
            ->and($column->type)
            ->toBe('text');
    });

    it('wraps a string label in a text label', function () {
        $column = new Column('name', 'Full name');

        expect($column->label)
            ->toBeInstanceOf(Label::class)
            ->and($column->label->text)
            ->toBe('Full name')
            ->and($column->label->type)
            ->toBe('text');
    });

    it('keeps a provided label instance', function () {
        $label = new Label('Custom');

        expect(new Column('name', $label)->label)->toBe($label);
    });

    it('rejects unknown types', function () {
        new Column('name', 'Name', 'nope');
    })->throws(InvalidArgumentException::class, "Column type 'nope' is not recognized.");

    it('accepts types registered with addType', function () {
        Column::addType('custom', 'my::custom');

        expect(new Column('name', 'Name', 'custom')->getViewPath())->toBe('my::custom');
    });

    it('registers the built-in types from config', function () {
        foreach (array_keys(config('piranha-grid.columns')) as $type) {
            expect(fn () => new Column('x', 'X', $type))->not->toThrow(InvalidArgumentException::class);
        }
    });
});

describe('fluent api', function () {
    it('has sensible defaults', function () {
        $column = new Column('name', 'Name');

        expect($column->sortable)
            ->toBeFalse()
            ->and($column->renderEmpty)
            ->toBeFalse()
            ->and($column->filter)
            ->toBeNull()
            ->and($column->callback)
            ->toBeNull();
    });

    it('can change the field', function () {
        expect(new Column('name', 'Name')->field('address.city')->field)->toBe('address.city');
    });

    it('can be made sortable', function () {
        expect(new Column('name', 'Name')->sortable()->sortable)->toBeTrue();
    });

    it('has no sort key by default', function () {
        $column = new Column('name', 'Name');

        expect($column->sortKey)->toBeNull()->and($column->sortCaseInsensitive)->toBeFalse();
    });

    it('stores a sort key and makes the column sortable', function () {
        $key = fn ($row) => $row['name'];
        $column = new Column('name', 'Name')->sortKey($key);

        expect($column->sortKey)
            ->toBe($key)
            ->and($column->sortable)
            ->toBeTrue()
            ->and($column->sortCaseInsensitive)
            ->toBeFalse();
    });

    it('can sort case-insensitively without a key', function () {
        $column = new Column('name', 'Name')->sortKey(caseInsensitive: true);

        expect($column->sortKey)
            ->toBeNull()
            ->and($column->sortCaseInsensitive)
            ->toBeTrue()
            ->and($column->sortable)
            ->toBeTrue();
    });

    it('can render empty values', function () {
        expect(new Column('name', 'Name')->renderEmpty()->renderEmpty)->toBeTrue();
    });

    it('stores a transform callback', function () {
        $callback = fn ($value) => strtoupper($value);
        $column = new Column('name', 'Name')->transform($callback);

        expect($column->callback)->toBe($callback);
    });

    it('creates and returns a filter', function () {
        $column = new Column('name', 'Name');

        $filter = $column->filter('Name');

        expect($filter)->toBeInstanceOf(Filter::class)->and($column->filter)->toBe($filter);
    });
});

describe('rendering', function () {
    it('resolves the view path from the type', function () {
        expect(new Column('name', 'Name')->getViewPath())->toBe('piranha-grid.theme::columns.text');
    });

    it('prefers an explicit view', function () {
        $column = new Column('name', 'Name')->view('my::view');

        expect($column->getViewPath())->toBe('my::view');
    });

    it('keeps existing keys when view() is called twice', function () {
        $column = new Column('name', 'Name')
            ->view('a', ['key' => 'first'])
            ->view('b', ['key' => 'second', 'other' => 1]);

        expect($column->viewData)->toBe(['key' => 'first', 'other' => 1]);
    });

    it('replaces view data with viewData()', function () {
        $column = new Column('name', 'Name')
            ->viewData(['a' => 1])
            ->viewData(['b' => 2]);

        expect($column->viewData)->toBe(['b' => 2]);
    });
});

it('serializes to an array', function () {
    $array = new Column('name', 'Name')->sortable()->toArray();

    expect($array)
        ->toHaveKeys(['name', 'field', 'type', 'sortable', 'label'])
        ->and($array['sortable'])
        ->toBeTrue();
});
