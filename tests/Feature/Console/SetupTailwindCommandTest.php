<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Tests\Feature\Console;

use Indrahulu\LaravelComponents\Tests\TestCase;

class SetupTailwindCommandTest extends TestCase
{
    private string $cssPath;

    protected function setUp(): void
    {
        parent::setUp();

        $this->cssPath = base_path('resources/css/app.css');
        $dir = dirname($this->cssPath);

        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        file_put_contents($this->cssPath, "@import 'tailwindcss';\n");
    }

    public function test_it_injects_required_tailwind_lines(): void
    {
        $this->artisan('laravel-components:setup-tailwind')
            ->assertExitCode(0);

        $content = (string) file_get_contents($this->cssPath);

        $this->assertStringContainsString("@import './vendor/laravel-components-theme.css';", $content);
        $this->assertStringContainsString("@source '../../vendor/indrahulu/laravel-components/resources/views/**/*.blade.php';", $content);
        $this->assertStringContainsString("@source './safelist/laravel-components.txt';", $content);
    }

    public function test_it_is_idempotent_when_run_multiple_times(): void
    {
        $this->artisan('laravel-components:setup-tailwind')
            ->assertExitCode(0);
        $this->artisan('laravel-components:setup-tailwind')
            ->assertExitCode(0);

        $content = (string) file_get_contents($this->cssPath);

        $this->assertSame(1, substr_count($content, "@import './vendor/laravel-components-theme.css';"));
        $this->assertSame(1, substr_count($content, "@source '../../vendor/indrahulu/laravel-components/resources/views/**/*.blade.php';"));
        $this->assertSame(1, substr_count($content, "@source './safelist/laravel-components.txt';"));
    }

    public function test_it_fails_when_css_file_is_missing(): void
    {
        $missingPath = base_path('resources/css/missing.css');

        if (is_file($missingPath)) {
            unlink($missingPath);
        }

        $this->artisan('laravel-components:setup-tailwind', ['--path' => 'resources/css/missing.css'])
            ->assertExitCode(1);
    }
}
