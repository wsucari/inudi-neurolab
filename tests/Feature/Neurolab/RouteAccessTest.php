<?php

namespace Tests\Feature\Neurolab;

use App\Http\Middleware\RoleMiddleware;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class RouteAccessTest extends TestCase
{
    use RefreshDatabase;

    private function protectedRoutes(): array
    {
        $result = [];
        foreach (Route::getRoutes() as $route) {
            foreach ($route->gatherMiddleware() as $middleware) {
                if (str_starts_with($middleware, RoleMiddleware::class.':')) {
                    $parameters = array_fill_keys($route->parameterNames(), 1);
                    $result[] = [$route->methods()[0], route($route->getName(), $parameters, false), explode(',', substr($middleware, strlen(RoleMiddleware::class) + 1))];
                }
            }
        }

        return $result;
    }

    public function test_every_role_restricted_route_denies_guests_and_other_roles(): void
    {
        $routes = $this->protectedRoutes();
        $this->assertGreaterThan(65, count($routes));
        foreach ($routes as [$method, $url]) {
            $this->json($method, $url)->assertUnauthorized();
        }
        foreach (['admin', 'teacher', 'student'] as $role) {
            $this->actingAs(User::factory()->create(['role' => $role, 'status' => 'active']));
            foreach ($routes as [$method, $url, $allowed]) {
                if (! in_array($role, $allowed, true)) {
                    $this->json($method, $url)->assertForbidden();
                }
            }
            Auth::forgetGuards();
        }
    }
}
