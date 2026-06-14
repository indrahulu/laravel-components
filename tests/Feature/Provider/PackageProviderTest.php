<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Tests\Feature\Provider;

use Illuminate\Contracts\Console\Kernel as ConsoleKernel;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use Indrahulu\LaravelComponents\LaravelComponentsServiceProvider;
use Indrahulu\LaravelComponents\Tests\TestCase;

class PackageProviderTest extends TestCase
{
    public function test_namespaced_component_tag_renders_successfully(): void
    {
        $html = Blade::render('<x-comp::input name="email" />');

        $this->assertStringContainsString('<input', $html);
        $this->assertStringContainsString('name="email"', $html);
    }

    public function test_publish_groups_are_registered(): void
    {
        $configPublishPaths = ServiceProvider::pathsToPublish(
            LaravelComponentsServiceProvider::class,
            'laravel-components-config'
        );
        $viewsPublishPaths = ServiceProvider::pathsToPublish(
            LaravelComponentsServiceProvider::class,
            'laravel-components-views'
        );
        $assetsPublishPaths = ServiceProvider::pathsToPublish(
            LaravelComponentsServiceProvider::class,
            'laravel-components-assets'
        );
        $themePublishPaths = ServiceProvider::pathsToPublish(
            LaravelComponentsServiceProvider::class,
            'laravel-components-theme'
        );
        $safelistPublishPaths = ServiceProvider::pathsToPublish(
            LaravelComponentsServiceProvider::class,
            'laravel-components-safelist'
        );
        $layoutsPublishPaths = ServiceProvider::pathsToPublish(
            LaravelComponentsServiceProvider::class,
            'laravel-components-layouts'
        );
        $skillPublishPaths = ServiceProvider::pathsToPublish(
            LaravelComponentsServiceProvider::class,
            'laravel-components-skill'
        );
        $docsPublishPaths = ServiceProvider::pathsToPublish(
            LaravelComponentsServiceProvider::class,
            'laravel-components-docs'
        );

        $this->assertNotEmpty($configPublishPaths);
        $this->assertNotEmpty($viewsPublishPaths);
        $this->assertNotEmpty($assetsPublishPaths);
        $this->assertNotEmpty($themePublishPaths);
        $this->assertNotEmpty($safelistPublishPaths);
        $this->assertNotEmpty($layoutsPublishPaths);
        $this->assertNotEmpty($skillPublishPaths);
        $this->assertNotEmpty($docsPublishPaths);
    }

    public function test_console_commands_are_registered(): void
    {
        $commands = $this->app->make(ConsoleKernel::class)->all();

        $this->assertArrayHasKey('laravel-components:setup-tailwind', $commands);
        $this->assertArrayHasKey('laravel-components:doctor', $commands);
        $this->assertArrayHasKey('laravel-components:generate-safelist', $commands);
    }
}
