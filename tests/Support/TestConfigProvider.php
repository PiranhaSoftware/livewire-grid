<?php

declare(strict_types=1);

namespace Piranha\Grid\Tests\Support;

use Illuminate\Support\ServiceProvider;
use Piranha\Grid\Tests\TestCase;

final class TestConfigProvider extends ServiceProvider
{
    public function register(): void
    {
        foreach (TestCase::$config as $key => $value) {
            $this->app['config']->set($key, $value);
        }
    }
}
