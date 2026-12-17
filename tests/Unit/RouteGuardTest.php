<?php

namespace MichaelJennings\RouteGuards\Tests\Unit;

use Exception;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Routing\Route;
use MichaelJennings\RouteGuards\RouteGuard;
use Mockery;

class RouteGuardTest extends TestCase
{
    public function testItPassesAuthorization()
    {
        $route = Mockery::mock(Route::class);

        $route->shouldReceive('getAction')->andReturn('TestController@index');
        $route->shouldReceive('parameters')->andReturn([]);

        $guard = new class extends RouteGuard {
            public function authorize(Route $route): bool
            {
                return true;
            }
        };

        $this->assertNull($guard->guard($route));
    }

    public function testItThrowsAnAuthorizationException()
    {
        $this->expectException(AuthorizationException::class);

        $route = Mockery::mock(Route::class);

        $route->shouldReceive('getAction')->andReturn('TestController@index');
        $route->shouldReceive('parameters')->andReturn([]);

        $guard = new class extends RouteGuard {
            public function authorize(Route $route): bool
            {
                return false;
            }
        };

        $this->assertNull($guard->guard($route));
    }

    public function testItAuthorizesUsingTheControllerMethodName()
    {
        $route = Mockery::mock(Route::class);

        $route->shouldReceive('getAction')->andReturn('TestController@index');
        $route->shouldReceive('parameters')->andReturn([]);

        $guard = new class extends RouteGuard {
            public function authorize(Route $route): bool
            {
                return false;
            }

            public function index(Route $route): bool
            {
                return true;
            }
        };

        $this->assertNull($guard->guard($route));
    }

    public function testItUsesTheDefaultNameIfThereIsNotAUses()
    {
        $route = Mockery::mock(Route::class);

        $route->shouldReceive('getAction')->andReturn(null);
        $route->shouldReceive('parameters')->andReturn([]);

        $guard = new class extends RouteGuard {
            public function authorize(Route $route): bool
            {
                return true;
            }
        };

        $this->assertNull($guard->guard($route));
    }

    public function testItThrowsACustomAuthorizationException()
    {
        $this->expectException(Exception::class);

        $route = Mockery::mock(Route::class);

        $route->shouldReceive('getAction')->andReturn('TestController@index');
        $route->shouldReceive('parameters')->andReturn([]);

        $guard = new class extends RouteGuard {
            public function index(Route $route): bool
            {
                return false;
            }

            public function indexFailed(): void
            {
                throw new Exception('Testing custom exceptions');
            }
        };

        $this->assertNull($guard->guard($route));
    }

    public function testItAuthorisesARouteBinding()
    {
        $route = Mockery::mock(Route::class);

        $route->shouldReceive('getAction')->andReturn('TestController@index');
        $route->shouldReceive('parameter')->andReturn('foo');

        $guard = new class extends RouteGuard {
            public function authorize(Route $route, string $parameter): bool
            {
                return $parameter === 'foo';
            }
        };

        $this->assertNull($guard->guard($route, 'test'));
    }

    public function testItBindsToTheFirstParameterIfABindingIsNotSpecified()
    {
        $route = Mockery::mock(Route::class);

        $route->shouldReceive('getAction')->andReturn('TestController@index');
        $route->shouldReceive('parameters')->andReturn(['foo' => 'bar']);
        $route->shouldReceive('parameter')->andReturn('bar');

        $guard = new class extends RouteGuard {
            public function authorize(Route $route, string $parameter): bool
            {
                return $parameter === 'bar';
            }
        };

        $this->assertNull($guard->guard($route));
    }

    public function testItDoesNotBindIfThereIsMoreThanOneParameter()
    {
        $route = Mockery::mock(Route::class);

        $route->shouldReceive('getAction')->andReturn('TestController@index');
        $route->shouldReceive('parameters')->andReturn(['foo' => 'bar', 'baz' => 'qux']);

        $guard = new class extends RouteGuard {
            public function authorize(Route $route, $parameter): bool
            {
                return is_null($parameter);
            }
        };

        $this->assertNull($guard->guard($route));
    }

    /**
     * @inheritDoc
     */
    protected function tearDown(): void
    {
        parent::tearDown();

        Mockery::close();
    }
}
