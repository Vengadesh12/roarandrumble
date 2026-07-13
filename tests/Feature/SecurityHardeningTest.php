<?php

namespace Tests\Feature;

use App\Http\Middleware\EnsureAdmin;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

class SecurityHardeningTest extends TestCase
{
    public function test_admin_middleware_rejects_non_admin_users(): void
    {
        $request = Request::create('/admin/profile');
        $request->setUserResolver(fn () => new User(['role' => 'user']));

        try {
            (new EnsureAdmin)->handle($request, fn () => response('allowed'));
            $this->fail('Non-admin request was allowed.');
        } catch (HttpException $exception) {
            $this->assertSame(403, $exception->getStatusCode());
        }
    }

    public function test_admin_middleware_allows_admin_users(): void
    {
        $request = Request::create('/admin/profile');
        $request->setUserResolver(fn () => new User(['role' => 'ADMIN']));

        $response = (new EnsureAdmin)->handle($request, fn () => response('allowed'));

        $this->assertSame(200, $response->getStatusCode());
        $this->assertSame('allowed', $response->getContent());
    }

    public function test_payment_deletion_requires_delete_method(): void
    {
        $route = Route::getRoutes()->getByName('payment.destroy');

        $this->assertSame(['DELETE'], $route->methods());
    }

    public function test_cors_does_not_allow_arbitrary_origins(): void
    {
        $this->assertNotContains('*', config('cors.allowed_origins'));
        $this->assertFalse(config('cors.supports_credentials'));
    }
}
