<?php

declare(strict_types=1);

use Carbon\Carbon;
use Illuminate\Support\Facades\Validator;
use Piranha\Grid\Filters\DateFilter;
use Piranha\Grid\Filters\Exceptions\ParametersNotAcceptedException;
use Piranha\Grid\Filters\TextFilter;
use Piranha\Grid\Models\Filter;

/**
 * @param array<string, mixed> $params
 *
 * @return list<string>
 */
function date_errors(array $params, string $day): array
{
    $rules = new DateFilter()
        ->withParams($params)
        ->rules();

    return Validator::make(['from' => $day], ['from' => $rules['from']])->errors()->get('from');
}

// @mago-expect lint:prefer-first-class-callable
afterEach(fn () => Carbon::setTestNow());

/**
 * @param array<string, mixed> $params
 *
 * @return list<string>
 */
function text_errors(array $params, string $text): array
{
    $rules = new TextFilter()
        ->withParams($params)
        ->rules();

    return Validator::make(['text' => $text], ['text' => $rules['']])->errors()->get('text');
}

describe('filter params', function () {
    test('are optional', function () {
        $filter = new DateFilter();

        expect($filter->constraints())->toBe(['min' => null, 'max' => null, 'weekdays' => null]);
    });

    it('leave the original handler unchanged', function () {
        $original = new DateFilter();
        $configured = $original->withParams(['min' => '2026-03-10']);

        expect($original->constraints()['min'])->toBeNull()->and($configured->constraints()['min'])->toBe('2026-03-10');
    });

    it('reject a param the filter does not have', function () {
        new DateFilter()->withParams(['minimum' => '2026-03-10']);
    })->throws(
        ParametersNotAcceptedException::class,
        "The date filter does not accept the param 'minimum'. It accepts: min, max, weekdays.",
    );

    it('reject a bad value', function (array $params, string $message) {
        new DateFilter()->withParams($params);
    })->with([
        'min that is not a date' => [['min' => 'whenever'], "'min' param must be a date"],
        'min that is a number' => [['min' => 5], "'min' param must be a date"],
        'min after max' => [
            ['min' => '2026-03-20', 'max' => '2026-03-10'],
            "'min' param (2026-03-20) is after its 'max' (2026-03-10)",
        ],
        'weekdays that is not a list' => [['weekdays' => 'weekdays'], "'weekdays' param must be a list"],
        'weekdays that is empty' => [['weekdays' => []], "'weekdays' param must be a list"],
        'weekdays with keys' => [['weekdays' => ['mon' => 1]], "'weekdays' param must be a list"],
        'weekday below range' => [['weekdays' => [0, 1]], 'must only have the numbers 1 (Monday) to 7 (Sunday)'],
        'weekday above range' => [['weekdays' => [1, 8]], 'must only have the numbers 1 (Monday) to 7 (Sunday)'],
        'weekday as a string' => [['weekdays' => ['1']], 'must only have the numbers 1 (Monday) to 7 (Sunday)'],
        'weekday twice' => [['weekdays' => [1, 1]], 'has a day more than once'],
    ])->throws(InvalidArgumentException::class);

    it('resolve relative dates each time, not when they are set', function () {
        $filter = new DateFilter()->withParams(['min' => 'today', 'max' => 'tomorrow']);

        Carbon::setTestNow('2026-03-10 09:00:00');

        expect($filter->constraints())->toMatchArray(['min' => '2026-03-10', 'max' => '2026-03-11']);

        Carbon::setTestNow('2026-03-20 09:00:00');

        expect($filter->constraints())->toMatchArray(['min' => '2026-03-20', 'max' => '2026-03-21']);
    });

    it('accept a date object', function () {
        $filter = new DateFilter()->withParams(['min' => Carbon::parse('2026-03-10 15:00')]);

        expect($filter->constraints()['min'])->toBe('2026-03-10');
    });
});

describe('date params on validation', function () {
    it('stop days before min', function () {
        expect(date_errors(['min' => '2026-03-10'], day: '2026-03-09'))
            ->not
            ->toBeEmpty()
            ->and(date_errors(['min' => '2026-03-10'], day: '2026-03-10'))
            ->toBeEmpty()
            ->and(date_errors(['min' => '2026-03-10'], day: '2026-03-11'))
            ->toBeEmpty();
    });

    it('stop days after max', function () {
        expect(date_errors(['max' => '2026-03-10'], day: '2026-03-11'))
            ->not
            ->toBeEmpty()
            ->and(date_errors(['max' => '2026-03-10'], day: '2026-03-10'))
            ->toBeEmpty();
    });

    it('stop days in the past with today', function () {
        Carbon::setTestNow('2026-03-10 23:59:00');

        expect(date_errors(['min' => 'today'], day: '2026-03-09'))
            ->not
            ->toBeEmpty()
            ->and(date_errors(['min' => 'today'], day: '2026-03-10'))
            ->toBeEmpty();
    });

    it('only allow the weekdays', function (string $day, bool $allowed) {
        // 2026-03-14 is a Saturday, and the 15th is a Sunday
        expect(date_errors(['weekdays' => [1, 2, 3, 4, 5]], $day) === [])->toBe($allowed);
    })->with([
        'monday' => ['2026-03-09', true],
        'friday' => ['2026-03-13', true],
        'saturday' => ['2026-03-14', false],
        'sunday' => ['2026-03-15', false],
        'next monday' => ['2026-03-16', true],
    ]);

    it('check a day against every limit', function () {
        $params = ['min' => '2026-03-10', 'max' => '2026-03-20', 'weekdays' => [1, 2, 3, 4, 5]];

        expect(date_errors($params, day: '2026-03-12'))
            ->toBeEmpty()
            ->and(date_errors($params, day: '2026-03-09'))
            ->not->toBeEmpty()->and(date_errors($params, day: '2026-03-21'))
            ->not->toBeEmpty()->and(date_errors($params, day: '2026-03-14'))
            ->not->toBeEmpty();
    });

    it('leave an empty value or a bad format to the other rules', function () {
        expect(date_errors(['weekdays' => [1]], day: ''))
            ->toBeEmpty()
            ->and(date_errors(['weekdays' => [1]], day: '10/03/2026'))
            ->toHaveCount(1);
    });
});

describe('date params on normalising', function () {
    it('ignore a day the params do not allow', function (string $day, mixed $expected) {
        $filter = new DateFilter()->withParams([
            'min' => '2026-03-10',
            'max' => '2026-03-20',
            'weekdays' => [1, 2, 3, 4, 5],
        ]);

        expect($filter->normalise('on', ['from' => $day]))->toBe($expected);
    })->with([
        'before min' => ['2026-03-09', null],
        'after max' => ['2026-03-21', null],
        'a weekend' => ['2026-03-14', null],
        'allowed' => ['2026-03-12', '2026-03-12'],
        'min itself' => ['2026-03-10', '2026-03-10'],
        'max itself' => ['2026-03-20', '2026-03-20'],
    ]);

    it('keep the allowed end of a range', function () {
        $filter = new DateFilter()->withParams(['weekdays' => [1, 2, 3, 4, 5]]);

        expect($filter->normalise('between', ['from' => '2026-03-14', 'to' => '2026-03-18']))->toBe([
            'from' => null,
            'to' => '2026-03-18',
        ]);
    });

    it('do not limit what the in-memory filter matches', function () {
        $filter = new DateFilter()->withParams(['min' => '2026-03-10']);

        // the rows are not limited, only what can be asked for
        expect($filter->matches('2026-03-01', 'on', '2026-03-01'))->toBeTrue();
    });
});

describe('params on a filter', function () {
    test('are applied to the handler', function () {
        $filter = new Filter('Joined', 'date')->params(['min' => '2026-03-10', 'weekdays' => [1, 2, 3, 4, 5]]);

        expect($filter->constraints())->toBe(['min' => '2026-03-10', 'max' => null, 'weekdays' => [1, 2, 3, 4, 5]]);
    });

    it('add to the params already set', function () {
        $filter = new Filter('Joined', 'date')->params(['min' => '2026-03-10'])->params(['weekdays' => [1]]);

        expect($filter->params)->toBe(['min' => '2026-03-10', 'weekdays' => [1]]);
    });

    it('replace a param set before', function () {
        $filter = new Filter('Joined', 'date')->params(['min' => '2026-03-10'])->params(['min' => '2026-03-12']);

        expect($filter->constraints()['min'])->toBe('2026-03-12');
    });

    it('fail when they are set, not when the grid renders', function () {
        new Filter('Joined', 'date')->params(['minimum' => 'today']);
    })->throws(ParametersNotAcceptedException::class, "does not accept the param 'minimum'");

    test('are refused by a filter that has none', function () {
        new Filter('Active', 'boolean')->params(['min' => 'today']);
    })->throws(ParametersNotAcceptedException::class, 'The boolean filter does not accept any params');

    it('have no constraints for a filter without them', function () {
        expect(new Filter('Active', 'boolean')->constraints())->toBeEmpty();
    });

    it('give the same handler behaviour when there are none', function () {
        expect(new Filter('Joined', 'date')
            ->handler()
            ->normalise('on', ['from' => '2026-03-14']))->toBe('2026-03-14');
    });
});

describe('text params', function () {
    test('are optional', function () {
        expect(new TextFilter()->constraints())->toBe(['min' => null, 'max' => null]);
    });

    it('leave the original handler unchanged', function () {
        $original = new TextFilter();
        $configured = $original->withParams(['min' => 3]);

        expect($original->constraints()['min'])->toBeNull()->and($configured->constraints()['min'])->toBe(3);
    });

    it('reject a param the filter does not have', function () {
        new TextFilter()->withParams(['length' => 3]);
    })->throws(
        ParametersNotAcceptedException::class,
        "The text filter does not accept the param 'length'. It accepts: min, max.",
    );

    it('reject a min that is greater than the max', function () {
        new TextFilter()->withParams(['min' => 10, 'max' => 3]);
    })->throws(InvalidArgumentException::class, "'min' parameter must not be greater than its 'max' parameter");

    it('accept a min equal to the max', function () {
        expect(new TextFilter()->withParams(['min' => 3, 'max' => 3])->constraints())->toBe(['min' => 3, 'max' => 3]);
    });

    it('resolve numeric strings', function () {
        $filter = new TextFilter()->withParams(['min' => '2', 'max' => '10']);

        expect($filter->constraints())->toBe(['min' => 2, 'max' => 10]);
    });

    it('ignore a limit that is not a whole number', function (mixed $limit) {
        $filter = new TextFilter()->withParams(['min' => $limit, 'max' => $limit]);

        expect($filter->constraints())->toBe(['min' => null, 'max' => null]);
    })->with([
        'text' => ['many'],
        'a decimal' => ['2.5'],
        'a negative string' => ['-1'],
        'a float' => [2.5],
        'null' => [null],
    ]);

    it('can limit just one end', function () {
        expect(new TextFilter()->withParams(['min' => 2])->constraints())
            ->toBe(['min' => 2, 'max' => null])
            ->and(new TextFilter()->withParams(['max' => 5])->constraints())
            ->toBe(['min' => null, 'max' => 5]);
    });

    it('do not limit what the in-memory filter matches', function () {
        $filter = new TextFilter()->withParams(['min' => 5]);

        // the rows are not limited, only what can be asked for
        expect($filter->matches('ab', 'contains', 'a'))->toBeTrue();
    });
});

describe('text params on validation', function () {
    it('have no length rules without params', function () {
        expect(new TextFilter()->rules())->toBe(['' => ['nullable', 'string']]);
    });

    it('add the limits to the rules', function () {
        expect(new TextFilter()->withParams(['min' => 2, 'max' => 5])->rules())->toBe([
            '' => ['nullable', 'string', 'min:2', 'max:5'],
        ]);
    });

    it('stop text shorter than min', function () {
        expect(text_errors(['min' => 3], text: 'ab'))
            ->not
            ->toBeEmpty()
            ->and(text_errors(['min' => 3], text: 'abc'))
            ->toBeEmpty()
            ->and(text_errors(['min' => 3], text: 'abcd'))
            ->toBeEmpty();
    });

    it('stop text longer than max', function () {
        expect(text_errors(['max' => 3], text: 'abcd'))
            ->not
            ->toBeEmpty()
            ->and(text_errors(['max' => 3], text: 'abc'))
            ->toBeEmpty();
    });

    it('count characters, not bytes', function () {
        expect(text_errors(['min' => 2, 'max' => 2], text: 'éé'))->toBeEmpty();
    });

    it('check text against both limits', function () {
        $params = ['min' => 2, 'max' => 4];

        expect(text_errors($params, text: 'a'))
            ->not->toBeEmpty()->and(text_errors($params, text: 'abc'))->toBeEmpty()->and(text_errors(
                $params,
                text: 'abcde',
            ))
            ->not->toBeEmpty();
    });

    it('leave an empty value to the other rules', function () {
        expect(text_errors(['min' => 3], text: ''))->toBeEmpty();
    });
});

describe('text params on a filter', function () {
    test('are applied to the handler', function () {
        $filter = new Filter('Name')->params(['min' => 2, 'max' => 10]);

        expect($filter->constraints())->toBe(['min' => 2, 'max' => 10]);
    });

    it('add to the params already set', function () {
        $filter = new Filter('Name')->params(['min' => 2])->params(['max' => 10]);

        expect($filter->params)->toBe(['min' => 2, 'max' => 10]);
    });

    it('replace a param set before', function () {
        $filter = new Filter('Name')->params(['min' => 2])->params(['min' => 4]);

        expect($filter->constraints()['min'])->toBe(4);
    });

    it('fail when they are set, not when the grid renders', function () {
        new Filter('Name')->params(['length' => 3]);
    })->throws(ParametersNotAcceptedException::class, "does not accept the param 'length'");

    it('fail when min is greater than max', function () {
        new Filter('Name')->params(['min' => 10, 'max' => 3]);
    })->throws(InvalidArgumentException::class, "'min' parameter must not be greater");

    it('have no limits without params', function () {
        expect(new Filter('Name')->constraints())->toBe(['min' => null, 'max' => null]);
    });
});
