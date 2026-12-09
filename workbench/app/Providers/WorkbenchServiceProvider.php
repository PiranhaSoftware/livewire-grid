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
        $toastThemes = ['daisyui', 'tailwind', 'flux', 'bootstrap'];
        $theme = getenv('PIRANHA_THEME') ?: 'daisyui';

        $this->app['config']->set([
            'piranha-toast.theme' =>
                'piranha-toast::theme.' . (in_array($theme, $toastThemes, strict: true) ? $theme : 'tailwind'),
            'cache.default' => 'array',
            'session.driver' => 'array',
            'queue.default' => 'sync',
            'database.connections.' . DemoDatabase::CONNECTION => DemoDatabase::connection(),
        ]);
    }
}

