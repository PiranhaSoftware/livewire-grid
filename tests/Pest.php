<?php

declare(strict_types=1);

use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;
use Piranha\Grid\Models\Theme;
use Piranha\Grid\Tests\Support\GridHarness;
use Piranha\Grid\Tests\TestCase;
use Symfony\Component\HttpKernel\Exception\HttpException;

uses(TestCase::class)->in(__DIR__);

/**
 * Assert that the grid refuses invalid state with a 422.
 *
 * Invalid state can be caused by a misconfigured grid, or request tampering.
 *
 * @param Closure(): mixed $action
 * @param string $key A fragment that must appear in the error
 */
function expect_rejected(Closure $action, string $key): void
{
    test()->withoutExceptionHandling();

    expect($action)->toThrow(function (HttpException $e) use ($key) {
        expect($e->getStatusCode())->toBe(422)->and($e->getMessage())->toContain($key);
    });
}

/**
 * Compose a grid for a test.
 *
 * Both closures are bound to the grid, so protected method are availale.
 *
 * @param class-string<GridHarness> $grid
 * @param Closure(): void $configure
 * @param (Closure(): iterable<array-key, mixed>)|null $dataset
 */
function grid(string $grid, Closure $configure, ?Closure $dataset = null): Testable
{
    GridHarness::$configureUsing = $configure;
    GridHarness::$datasetUsing = $dataset;

    return Livewire::test($grid);
}

/**
 * Fetch a value that the grid shares with its views, such as a helper closure.
 */
function view_value(Testable $grid, string $key): mixed
{
    $value = null;

    $grid->assertViewHas($key, function (mixed $actual) use (&$value): bool {
        $value = $actual;

        return true;
    });

    return $value;
}

function use_theme(string $name): void
{
    $view = app('view');

    $view->replaceNamespace('piranha-grid.theme', [
        new Theme($name)->getPath(),
        new Theme('semantic')->getPath(),
    ]);

    $view->getFinder()->flush();

    Theme::resetActive();
}
