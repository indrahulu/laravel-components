<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Tests\Feature\Layout;

use Illuminate\Support\Facades\Blade;
use Indrahulu\LaravelComponents\Tests\TestCase;

class DefaultLayoutTest extends TestCase
{
    public function test_it_renders_default_layout_with_required_content(): void
    {
        $html = Blade::render(
            <<<'BLADE'
            @extends('laravel-components::layout.default')

            @section('content')
                <p>Dashboard Content</p>
            @endsection
            BLADE
        );

        $this->assertStringContainsString('<main', $html);
        $this->assertStringContainsString('Dashboard Content', $html);
        $this->assertStringContainsString('Dashboard', $html);
    }

    public function test_it_allows_overriding_layout_sections(): void
    {
        $html = Blade::render(
            <<<'BLADE'
            @extends('laravel-components::layout.default')

            @section('windowTitle', 'Users')
            @section('pageTitle', 'User Management')
            @section('metaDescription', 'User listing page')
            @section('sidebarMenu')
                <a href="/users">Users</a>
            @endsection
            @section('userMenu')
                <span>Jane Doe</span>
            @endsection
            @section('content')
                <p>Users Content</p>
            @endsection
            BLADE
        );

        $this->assertStringContainsString('<title>Users -', $html);
        $this->assertStringContainsString('User Management', $html);
        $this->assertStringContainsString('User listing page', $html);
        $this->assertStringContainsString('Jane Doe', $html);
        $this->assertStringContainsString('Users Content', $html);
    }
}
