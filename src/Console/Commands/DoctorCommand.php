<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Console\Commands;

use Illuminate\Console\Command;

class DoctorCommand extends Command
{
    protected $signature = 'laravel-components:doctor {--path=resources/css/app.css : Path to host CSS entry file}';

    protected $description = 'Run diagnostics for Laravel Components theme and Tailwind integration';

    public function handle(): int
    {
        $checks = [
            $this->checkThemeConfigFile(),
            $this->checkActiveThemeExists(),
            $this->checkPublishedThemeCss(),
            $this->checkPublishedSafelist(),
            ...$this->checkCssIntegration(),
        ];

        $hasFailure = false;

        foreach ($checks as $check) {
            $status = $check['status'];
            $message = $check['message'];
            $hint = $check['hint'];

            if ($status === 'FAIL') {
                $hasFailure = true;
                $this->error("[FAIL] {$message}");
            } elseif ($status === 'WARN') {
                $this->warn("[WARN] {$message}");
            } else {
                $this->info("[OK] {$message}");
            }

            if ($hint !== null) {
                $this->line("      {$hint}");
            }
        }

        return $hasFailure ? self::FAILURE : self::SUCCESS;
    }

    /**
     * @return array{status:string,message:string,hint:?string}
     */
    private function checkThemeConfigFile(): array
    {
        $path = config_path('laravel-components.php');

        if (! is_file($path)) {
            return [
                'status' => 'WARN',
                'message' => "Published config missing at {$path}",
                'hint' => 'Run: php artisan vendor:publish --tag=laravel-components-config',
            ];
        }

        return [
            'status' => 'OK',
            'message' => "Config file found: {$path}",
            'hint' => null,
        ];
    }

    /**
     * @return array{status:string,message:string,hint:?string}
     */
    private function checkActiveThemeExists(): array
    {
        $activeTheme = (string) config('laravel-components.theme.active', 'default');
        $theme = config("laravel-components.themes.{$activeTheme}");

        if (! is_array($theme)) {
            return [
                'status' => 'FAIL',
                'message' => "Active theme '{$activeTheme}' is not defined.",
                'hint' => 'Define the theme under laravel-components.themes or switch theme.active.',
            ];
        }

        return [
            'status' => 'OK',
            'message' => "Active theme '{$activeTheme}' is configured.",
            'hint' => null,
        ];
    }

    /**
     * @return array{status:string,message:string,hint:?string}
     */
    private function checkPublishedThemeCss(): array
    {
        $path = resource_path('css/vendor/laravel-components-theme.css');

        if (! is_file($path)) {
            return [
                'status' => 'WARN',
                'message' => "Published theme CSS missing: {$path}",
                'hint' => 'Run: php artisan vendor:publish --tag=laravel-components-theme',
            ];
        }

        return [
            'status' => 'OK',
            'message' => "Theme CSS found: {$path}",
            'hint' => null,
        ];
    }

    /**
     * @return array{status:string,message:string,hint:?string}
     */
    private function checkPublishedSafelist(): array
    {
        $path = resource_path('css/safelist/laravel-components.txt');

        if (! is_file($path)) {
            return [
                'status' => 'WARN',
                'message' => "Published safelist missing: {$path}",
                'hint' => 'Run: php artisan vendor:publish --tag=laravel-components-safelist',
            ];
        }

        return [
            'status' => 'OK',
            'message' => "Safelist found: {$path}",
            'hint' => null,
        ];
    }

    /**
     * @return array<int, array{status:string,message:string,hint:?string}>
     */
    private function checkCssIntegration(): array
    {
        $filePath = $this->resolveCssPath();

        if (! is_file($filePath)) {
            return [[
                'status' => 'FAIL',
                'message' => "CSS entry file not found: {$filePath}",
                'hint' => 'Run setup helper or set --path to your CSS entry file.',
            ]];
        }

        $content = (string) file_get_contents($filePath);
        $checks = [];

        $checks[] = $this->containsCheck(
            $content,
            "@import './vendor/laravel-components-theme.css';",
            'Theme CSS import is present in app.css.',
            'Theme CSS import is missing in app.css.',
            'Run: php artisan laravel-components:setup-tailwind'
        );

        $hasViewSource = str_contains($content, "@source '../../vendor/indrahulu/laravel-components/resources/views/**/*.blade.php';")
            || str_contains($content, 'laravel-components/resources/views/**/*.blade.php');

        $checks[] = [
            'status' => $hasViewSource ? 'OK' : 'WARN',
            'message' => $hasViewSource
                ? 'Package view @source is present in app.css.'
                : 'Package view @source is missing in app.css.',
            'hint' => $hasViewSource ? null : 'Add @source for package views (vendor or local package path).',
        ];

        $checks[] = $this->containsCheck(
            $content,
            "@source './safelist/laravel-components.txt';",
            'Safelist @source is present in app.css.',
            'Safelist @source is missing in app.css.',
            'Run: php artisan laravel-components:setup-tailwind'
        );

        return $checks;
    }

    /**
     * @return array{status:string,message:string,hint:?string}
     */
    private function containsCheck(
        string $content,
        string $needle,
        string $okMessage,
        string $warnMessage,
        string $hint
    ): array {
        if (str_contains($content, $needle)) {
            return [
                'status' => 'OK',
                'message' => $okMessage,
                'hint' => null,
            ];
        }

        return [
            'status' => 'WARN',
            'message' => $warnMessage,
            'hint' => $hint,
        ];
    }

    private function resolveCssPath(): string
    {
        $inputPath = trim((string) $this->option('path'));

        if ($inputPath === '') {
            return resource_path('css/app.css');
        }

        if (str_starts_with($inputPath, '/') || preg_match('/^[A-Za-z]:[\\\\\\/]/', $inputPath) === 1) {
            return $inputPath;
        }

        return base_path($inputPath);
    }
}

