<?php

namespace Versioon\MenuBuilder\Tests;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Laravel\Nova\Http\Middleware\Authenticate;
use Laravel\Nova\Nova;
use Versioon\MenuBuilder\MenuBuilder;

class AuthorizationTest extends TestCase
{
    public function test_every_route_requires_a_login()
    {
        $routes = collect(Route::getRoutes()->getRoutes())
            ->filter(fn ($route) => Str::is(['nova-vendor/nova-menu/*', '*menus'], $route->uri()));

        $this->assertCount(7, $routes);
        foreach ($routes as $route) {
            $this->assertNotEmpty(array_intersect(['nova:api', Authenticate::class], $route->gatherMiddleware()), $route->uri());
        }
    }

    public function test_the_registered_tool_decides_who_gets_in()
    {
        $this->getJson('/nova-vendor/nova-menu/menus')->assertOk();

        Nova::$tools = [MenuBuilder::make()->canSee(fn () => false)];
        $this->getJson('/nova-vendor/nova-menu/menus')->assertForbidden();

        Nova::$tools = [];
        $this->getJson('/nova-vendor/nova-menu/menus')->assertForbidden();
    }
}
