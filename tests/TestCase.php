<?php

namespace Versioon\MenuBuilder\Tests;

use Illuminate\Support\Facades\Route;
use Laravel\Nova\Nova;
use Orchestra\Testbench\TestCase as Orchestra;
use Versioon\MenuBuilder\MenuBuilder;
use Versioon\MenuBuilder\MenuBuilderServiceProvider;

abstract class TestCase extends Orchestra
{
    public function setUp(): void
    {
        parent::setUp();

        Route::middlewareGroup('nova', []);
        Route::middlewareGroup('nova:api', []);
        Nova::$tools = [MenuBuilder::make()];

        $this->setUpDatabase($this->app);
    }

    protected function getPackageProviders($app)
    {
        return [
            MenuBuilderServiceProvider::class,
        ];
    }

    protected function setUpDatabase()
    {
        $this->artisan('migrate:fresh');
    }
}
