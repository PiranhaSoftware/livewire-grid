<?php

declare(strict_types=1);

use Carbon\Carbon;
use Carbon\CarbonImmutable;
use Livewire\Features\SupportTesting\Testable;
use Piranha\Grid\Models\Column;
use Piranha\Grid\Tests\Support\BareGrid;

dataset('themes', ['semantic', 'daisyui']);

/**
 * @param (Closure(Column): mixed)|null $configure
 */
function render_value(string $type, mixed $value, ?Closure $configure = null): Testable
{
    return grid(
        BareGrid::class,
        configure: function () use ($type, $configure) {
            $column = $this->column('value', 'Value', $type);

            if ($configure !== null) {
                $configure->call($this, $column);
            }
        },
        dataset: fn () => [['id' => 1, 'value' => $value]],
    );
}

describe('text', function () {
    it('renders the value', function (string $theme) {
        use_theme($theme);

        render_value('text', value: 'Alice Archer')->assertSeeHtml('<span>Alice Archer</span>');
    })->with('themes');

    it('escapes html', function (string $theme) {
        use_theme($theme);

        render_value('text', value: '<b>Bold</b>')
            ->assertSeeHtml('&lt;b&gt;Bold&lt;/b&gt;')
            ->assertDontSeeHtml('<b>Bold</b>');
    })->with('themes');

    it('renders zero', function () {
        render_value('text', value: 0)->assertSeeHtml('<span>0</span>');
    });

    it('renders a placeholder for null and empty strings', function (mixed $value) {
        render_value('text', $value)->assertSeeHtml('>-</span>');
    })->with([
        'null' => [null],
        'empty string' => [''],
    ]);
});

describe('link', function () {
    it('links to a string value', function (string $theme) {
        use_theme($theme);

        render_value('link', value: 'https://example.com')
            ->assertSeeHtml('href="https://example.com"')
            ->assertSee('https://example.com');
    })->with('themes');

    it('can have text and attributes', function (string $theme) {
        use_theme($theme);

        render_value('link', value: [
            'href' => 'https://docs.example.com',
            'text' => 'Docs',
            'target' => '_blank',
        ])
            ->assertSeeHtml('href="https://docs.example.com"')
            ->assertSeeHtml('target="_blank"')
            ->assertSee('Docs');
    })->with('themes');

    it('keeps a class that is given', function (string $theme) {
        use_theme($theme);

        render_value('link', value: ['href' => 'https://example.com', 'class' => 'external'])
            ->assertSeeHtml('external');
    })->with('themes');

    it('escapes the text', function (string $theme) {
        use_theme($theme);

        render_value('link', value: ['href' => 'https://example.com', 'text' => '<b>Bold</b>'])
            ->assertSeeHtml('&lt;b&gt;Bold&lt;/b&gt;')
            ->assertDontSeeHtml('<b>Bold</b>');
    })->with('themes');

    it('does not render the text as an attribute in the daisyui theme', function () {
        use_theme('daisyui');

        render_value('link', value: ['href' => 'https://example.com', 'text' => 'Docs'])
            ->assertDontSeeHtml('text="Docs"');
    });

    it('does not render the text as an attribute in the semantic theme', function () {
        use_theme('semantic');

        render_value('link', value: ['href' => 'https://example.com', 'text' => 'Docs'])
            ->assertDontSeeHtml('text="Docs"');
    });
});

describe('email', function () {
    it('links to the address in a string value', function (string $theme) {
        use_theme($theme);

        render_value('email', value: 'alice@example.com')
            ->assertSeeHtml('href="mailto:alice@example.com"')
            ->assertSee('alice@example.com');
    })->with('themes');

    it('can have text that differs from the address', function (string $theme) {
        use_theme($theme);

        render_value('email', value: ['email' => 'alice@example.com', 'text' => 'Alice'])
            ->assertSeeHtml('href="mailto:alice@example.com"')
            ->assertSee('Alice');
    })->with('themes');

    it('uses the text as the address when there is no email', function (string $theme) {
        use_theme($theme);

        render_value('email', value: ['text' => 'alice@example.com'])
            ->assertSeeHtml('href="mailto:alice@example.com"');
    })->with('themes');

    it('has an email class', function (string $theme) {
        use_theme($theme);

        render_value('email', value: 'alice@example.com')->assertSeeHtml('email"');
    })->with('themes');

    it('separates a class that is given from its own', function (string $theme) {
        use_theme($theme);

        render_value('email', value: ['text' => 'alice@example.com', 'class' => 'foo'])
            ->assertSeeHtml('email foo')
            ->assertDontSeeHtml('emailfoo');
    })
        ->with('themes');

    it('does not render the email as an attribute', function (string $theme) {
        use_theme($theme);

        render_value('email', value: ['email' => 'alice@example.com', 'text' => 'Alice'])
            ->assertDontSeeHtml('email="alice@example.com"');
    })
        ->with('themes');
});

describe('tags', function () {
    it('renders a string as a single tag', function (string $theme) {
        use_theme($theme);

        render_value('tags', value: 'Active')->assertSee('Active');
    })->with('themes');

    it('renders a list of strings', function (string $theme) {
        use_theme($theme);

        render_value('tags', value: ['Active', 'Verified'])
            ->assertSee('Active')
            ->assertSee('Verified');
    })->with('themes');

    it('renders objects with a style', function (string $theme) {
        use_theme($theme);

        render_value('tags', value: [(object) ['text' => 'Active', 'style' => 'success'], 'Plain'])
            ->assertSee('Active')
            ->assertSee('Plain');
    })->with('themes');

    it('escapes html', function (string $theme) {
        use_theme($theme);

        render_value('tags', value: ['<b>Bold</b>'])
            ->assertSeeHtml('&lt;b&gt;Bold&lt;/b&gt;')
            ->assertDontSeeHtml('<b>Bold</b>');
    })->with('themes');

    it('renders a placeholder for null', function () {
        render_value('tags', value: null)->assertSeeHtml('>-</span>');
    });

    it('accepts tags given as arrays', function (string $theme) {
        use_theme($theme);

        render_value('tags', value: [['text' => 'Active', 'style' => 'success']])
            ->assertSee('Active');
    })
        ->with('themes');

    it('styles tags in the semantic theme', function () {
        use_theme('semantic');

        render_value('tags', value: [(object) ['text' => 'Active', 'style' => 'success'], 'Plain'])
            ->assertSeeHtml('style-success')
            ->assertSeeHtml('style-default');
    });

    it('styles tags in the daisyui theme', function (string $style, string $class) {
        use_theme('daisyui');

        render_value('tags', value: [(object) ['text' => 'Tag', 'style' => $style]])->assertSeeHtml($class);
    })->with([
        'danger' => ['danger', 'badge-error'],
        'warning' => ['warning', 'badge-warning'],
        'success' => ['success', 'badge-success'],
        'info' => ['info', 'badge-info'],
        'neutral' => ['neutral', 'badge-neutral'],
        'ghost' => ['ghost', 'badge-ghost'],
        'primary' => ['primary', 'badge-primary'],
    ]);

    it('styles secondary and accent tags in the daisyui theme', function (string $style, string $class) {
        use_theme('daisyui');

        render_value('tags', value: [(object) ['text' => 'Tag', 'style' => $style]])->assertSeeHtml($class);
    })->with([
        'secondary' => ['secondary', 'badge-secondary'],
        'accent' => ['accent', 'badge-accent'],
    ]);
});

describe('view', function () {
    it('renders an object with a render method', function () {
        $renderer = new class {
            public function render(): string
            {
                return '<b>custom</b>';
            }
        };

        render_value('view', value: null, configure: fn (Column $column) => $column->transform(fn () => $renderer))
            ->assertSeeHtml('<b>custom</b>');
    });

    it('renders a view', function () {
        render_value(
            'view',
            value: null,
            configure: fn (Column $column) => $column->transform(
                fn () => view('grid-tests::toolbar', ['extra' => 'hello', 'tableName' => 'people']),
            ),
        )->assertSee('Custom toolbar extra=hello table=people');
    });
});

describe('datetime', function () {
    it('renders date and time', function (string $theme) {
        use_theme($theme);

        render_value('datetime', value: '2025-03-14 09:30:00')
            ->assertSee('2025-03-14 09:30:00')
            ->assertSeeHtml('datetime="2025-03-14T09:30:00+00:00"');
    })->with('themes');

    it('renders a date', function () {
        render_value('datetime.date', value: '2025-03-14 09:30:00')
            ->assertSee('Mar 14, 2025')
            ->assertSeeHtml('datetime="2025-03-14T09:30:00+00:00"');
    });

    it('renders a date with the day', function () {
        render_value('datetime.day-date', value: '2025-03-14 09:30:00')->assertSee('Fri, Mar 14, 2025');
    });

    it('renders the difference from now', function () {
        render_value('datetime.diff', Carbon::now()->subDays(3))->assertSee('3 days ago');
    });

    it('accepts date objects as well as strings', function (mixed $value) {
        // closures in a dataset row are passed through as they are
        if ($value instanceof Closure) {
            $value = $value();
        }

        render_value('datetime.date', $value)->assertSee('Mar 14, 2025');
    })->with([
        'string' => ['2025-03-14 09:30:00'],
        'carbon' => [fn () => Carbon::parse('2025-03-14 09:30:00')],
        'immutable' => [fn () => CarbonImmutable::parse('2025-03-14 09:30:00')],
        'datetime' => [fn () => new DateTimeImmutable('2025-03-14 09:30:00')],
    ]);

    it('renders a placeholder for null', function (string $type) {
        render_value($type, value: null)->assertSeeHtml('>-</span>');
    })->with(['datetime', 'datetime.date', 'datetime.day-date', 'datetime.diff']);
});

describe('headers and cells', function () {
    it('renders the label of each column in the header', function (string $theme) {
        use_theme($theme);

        render_value('text', value: 'x')->assertSee('Value');
    })->with('themes');

    it('escapes labels', function () {
        grid(
            BareGrid::class,
            configure: fn () => $this->column('value', '<i>Value</i>'),
            dataset: fn () => [['id' => 1, 'value' => 'x']],
        )
            ->assertSeeHtml('&lt;i&gt;Value&lt;/i&gt;')
            ->assertDontSeeHtml('<i>Value</i>');
    });

    it('applies the column class to its cells', function (string $theme) {
        use_theme($theme);

        render_value('text', value: 'x', configure: fn (Column $column) => $column->class(
            'w-24',
        ))->assertSeeHtml('w-24');
    })->with('themes');
});
