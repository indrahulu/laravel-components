<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Tests\Feature\Console;

use Indrahulu\LaravelComponents\Tests\TestCase;

class DoctorCommandTest extends TestCase
{
    private string $cssPath;

    protected function setUp(): void
    {
        parent::setUp();

        $this->cssPath = base_path('resources/css/app.css');
        $cssDir = dirname($this->cssPath);

        if (! is_dir($cssDir)) {
            mkdir($cssDir, 0755, true);
        }

        if (! is_dir(dirname(resource_path('css/vendor/laravel-components-theme.css')))) {
            mkdir(dirname(resource_path('css/vendor/laravel-components-theme.css')), 0755, true);
        }

        if (! is_dir(dirname(resource_path('css/safelist/laravel-components.txt')))) {
            mkdir(dirname(resource_path('css/safelist/laravel-components.txt')), 0755, true);
        }
    }

    public function test_it_reports_failure_when_active_theme_is_invalid(): void
    {
        config()->set('laravel-components.theme.active', 'missing');
        file_put_contents($this->cssPath, "@import 'tailwindcss';\n");

        $this->artisan('laravel-components:doctor')
            ->assertExitCode(1);
    }

    public function test_it_reports_success_for_valid_setup(): void
    {
        config()->set('laravel-components.theme.active', 'default');

        file_put_contents(resource_path('css/vendor/laravel-components-theme.css'), '/* theme */');
        file_put_contents(resource_path('css/safelist/laravel-components.txt'), 'text-text-primary');
        file_put_contents($this->cssPath, implode("\n", [
            "@import 'tailwindcss';",
            "@import './vendor/laravel-components-theme.css';",
            "@source '../../vendor/indrahulu/laravel-components/resources/views/**/*.blade.php';",
            "@source './safelist/laravel-components.txt';",
            '',
        ]));

        $this->artisan('laravel-components:doctor')
            ->assertExitCode(0);
    }
}

