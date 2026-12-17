<?php

namespace MichaelJennings\RouteGuards\Tests\Unit;

use Illuminate\Support\Facades\Route;
use MichaelJennings\RouteGuards\Tests\Fixtures\TestGuard;

class RoutesTest extends TestCase
{
    public function testItAddsTheGuardToTheRoute()
    {
        $route = Route::get('test')->guard(TestGuard::class);

        $this->assertEquals([TestGuard::class], $route->action['guard']);
    }

    public function testItAddsTheGuardWithABinding()
    {
        $route = Route::get('test')->guard(TestGuard::class, 'test');

        $this->assertEquals(['test' => TestGuard::class], $route->action['guard']);
    }

    public function testItAddsMultipleGuards()
    {
        $route = Route::get('test')->guard(TestGuard::class, 'foo')->guard(TestGuard::class, 'bar');

        $this->assertEquals([
            'foo' => TestGuard::class,
            'bar' => TestGuard::class
        ], $route->action['guard']);
    }

    public function testItAddsAGuardThroughTheAction()
    {
        $route = Route::get('test', ['guard' => TestGuard::class]);

        $this->assertEquals(TestGuard::class, $route->action['guard']);
    }

    public function testItAddsAGuardForABindingThroughTheAction()
    {
        $route = Route::get('test', ['guard' => ['test' => TestGuard::class]]);

        $this->assertEquals(['test' => TestGuard::class], $route->action['guard']);
    }
}
