<?php

declare(strict_types=1);

namespace Piranha\Grid\Tests;

use Illuminate\Support\ServiceProvider;
use Livewire\LivewireServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;
use Piranha\Grid\Providers\PiranhaGridServiceProvider;
use Piranha\Grid\Tests\Support\StaticState;
use Piranha\Grid\Tests\Support\TestConfigProvider;

class TestCase extends Orchestra
{
    /**
     * @var array<string, mixed>
     */
    public static array $config = [];

    /**
     * @param array<string, mixed> $config
     */
    public function bootWith(array $config): void
    {
        StaticState::reset();

        self::$config = $config;

        $this->refreshApplication();
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('app.key', 'base64:' . base64_encode(str_repeat('a', times: 32)));
    }

    /**
     * @return array<int, class-string<ServiceProvider>>
     */
    protected function getPackageProviders($app): array
    {
        return [
            LivewireServiceProvider::class,
            // before the package, so that its config is applied first
            TestConfigProvider::class,
            PiranhaGridServiceProvider::class,
        ];
    }

    protected function setUp(): void
    {
        self::$config = [];

        StaticState::reset();

        parent::setUp();

        $this->app->make('view')->addNamespace('grid-tests', __DIR__ . '/Support/views');
    }
}
