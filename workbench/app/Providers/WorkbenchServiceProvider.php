<?php

declare(strict_types=1);

namespace Workbench\App\Providers;

use Illuminate\Support\ServiceProvider;
use Workbench\App\Support\DemoDatabase;

final class WorkbenchServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(dirname(__DIR__, levels: 2) . '/resources/views', 'demo');
    }

    public function register(): void
    {
        $this->app['config']->set([
            'cache.default' => 'array',
            'session.driver' => 'array',
            'queue.default' => 'sync',
            'database.connections.' . DemoDatabase::CONNECTION => DemoDatabase::connection(),
        ]);
    }
}

