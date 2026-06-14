<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Tests\Feature\Utilities;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Indrahulu\LaravelComponents\Concerns\PreservesIndexState;
use Indrahulu\LaravelComponents\Tests\TestCase;
use stdClass;

class PreservesIndexStateTest extends TestCase
{
    public function test_it_sanitizes_scalar_and_nested_query_values(): void
    {
        $keeper = new PreservesIndexStateHarness;

        $sanitized = $keeper->sanitize([
            'search' => 'term',
            'page' => 2,
            'nested' => [
                'valid' => 'yes',
                'invalid' => new stdClass,
            ],
            'invalid_root' => new stdClass,
            'empty_nested' => [],
        ]);

        $this->assertSame([
            'search' => 'term',
            'page' => '2',
            'nested' => [
                'valid' => 'yes',
            ],
        ], $sanitized);
    }

    public function test_it_uses_previous_url_query_state_when_captured_state_is_empty(): void
    {
        $request = Request::create(
            '/users/create',
            'GET',
            ['page' => '1'],
            [],
            [],
            ['HTTP_REFERER' => 'http://localhost/users?search=john&rows=25']
        );
        $this->app->instance('request', $request);

        $keeper = new PreservesIndexStateHarness;
        $state = $keeper->resolveForRedirect();

        $this->assertSame([
            'search' => 'john',
            'rows' => '25',
        ], $state);
    }

    public function test_it_redirects_to_index_route_with_captured_state(): void
    {
        Route::get('/users', static fn (): string => 'ok')->name('users.index');

        $keeper = new PreservesIndexStateHarness;
        $keeper->setState([
            'search' => 'jane',
            'rows' => '50',
        ]);

        $response = $keeper->redirectTo('users.index');

        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertStringContainsString('search=jane', $response->getTargetUrl());
        $this->assertStringContainsString('rows=50', $response->getTargetUrl());
    }
}

class PreservesIndexStateHarness
{
    use PreservesIndexState;

    public function sanitize(array $query): array
    {
        return $this->sanitizeIndexQueryState($query);
    }

    public function resolveForRedirect(): array
    {
        return $this->resolveIndexQueryStateForRedirect();
    }

    public function redirectTo(string $routeName): mixed
    {
        return $this->redirectToIndexWithState($routeName);
    }

    public function setState(array $state): void
    {
        $this->indexQueryState = $state;
    }
}
