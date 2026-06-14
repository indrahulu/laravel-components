<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Console\Commands;

use Illuminate\Console\Command;

class GenerateSafelistCommand extends Command
{
    protected $signature = 'laravel-components:generate-safelist {--output=resources/css/safelist/laravel-components.txt : Output path for generated safelist file}';

    protected $description = 'Generate Tailwind safelist entries from the active Laravel Components theme config';

    public function handle(): int
    {
        $activeTheme = (string) config('laravel-components.theme.active', 'default');
        $theme = config("laravel-components.themes.{$activeTheme}");

        if (! is_array($theme)) {
            $this->error("Active theme '{$activeTheme}' is not defined.");

            return self::FAILURE;
        }

        $classes = $this->collectClasses($theme);
        $outputPath = $this->resolveOutputPath();
        $outputDir = dirname($outputPath);

        if (! is_dir($outputDir) && ! mkdir($outputDir, 0755, true) && ! is_dir($outputDir)) {
            $this->error("Unable to create output directory: {$outputDir}");

            return self::FAILURE;
        }

        file_put_contents($outputPath, implode(PHP_EOL, $classes).PHP_EOL);

        $this->info("Safelist generated for theme '{$activeTheme}'.");
        $this->line("Output: {$outputPath}");
        $this->line('Entries: '.count($classes));

        return self::SUCCESS;
    }

    /**
     * @param array<string, mixed> $theme
     * @return array<int, string>
     */
    private function collectClasses(array $theme): array
    {
        $classes = [];
        $stack = [$theme];

        while ($stack !== []) {
            $current = array_pop($stack);

            if (! is_array($current)) {
                continue;
            }

            foreach ($current as $value) {
                if (is_array($value)) {
                    $stack[] = $value;
                    continue;
                }

                if (! is_string($value)) {
                    continue;
                }

                $parts = preg_split('/\s+/', trim($value)) ?: [];

                foreach ($parts as $part) {
                    if ($part !== '') {
                        $classes[$part] = true;
                    }
                }
            }
        }

        $resolved = array_keys($classes);
        sort($resolved);

        return $resolved;
    }

    private function resolveOutputPath(): string
    {
        $output = trim((string) $this->option('output'));

        if ($output === '') {
            return resource_path('css/safelist/laravel-components.txt');
        }

        if (str_starts_with($output, '/') || preg_match('/^[A-Za-z]:[\\\\\\/]/', $output) === 1) {
            return $output;
        }

        return base_path($output);
    }
}

