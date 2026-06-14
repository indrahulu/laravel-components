<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Console\Commands;

use Illuminate\Console\Command;

class SetupTailwindCommand extends Command
{
    protected $signature = 'laravel-components:setup-tailwind {--path=resources/css/app.css : Path to host CSS entry file}';

    protected $description = 'Inject Laravel Components theme import and Tailwind @source directives into app.css';

    public function handle(): int
    {
        $filePath = $this->resolveFilePath();

        if (! is_file($filePath)) {
            $this->error("CSS file not found: {$filePath}");
            $this->line('Create the file first, then rerun this command.');

            return self::FAILURE;
        }

        $content = (string) file_get_contents($filePath);
        $linesToEnsure = $this->requiredLines();
        $inserted = [];

        foreach ($linesToEnsure as $line) {
            if (! str_contains($content, $line)) {
                $content = rtrim($content).PHP_EOL.PHP_EOL.$line.PHP_EOL;
                $inserted[] = $line;
            }
        }

        file_put_contents($filePath, $content);

        if ($inserted === []) {
            $this->info('Tailwind setup already configured. No changes made.');
        } else {
            $this->info("Updated {$filePath}");

            foreach ($inserted as $line) {
                $this->line("  + {$line}");
            }
        }

        $this->line('Next step: run `npm run build` or `npm run dev`.');

        return self::SUCCESS;
    }

    private function resolveFilePath(): string
    {
        $inputPath = (string) $this->option('path');
        $normalizedPath = trim($inputPath);

        if ($normalizedPath === '') {
            return resource_path('css/app.css');
        }

        if (str_starts_with($normalizedPath, '/') || preg_match('/^[A-Za-z]:[\\\\\\/]/', $normalizedPath) === 1) {
            return $normalizedPath;
        }

        return base_path($normalizedPath);
    }

    /**
     * @return array<int, string>
     */
    private function requiredLines(): array
    {
        return [
            "@import './vendor/laravel-components-theme.css';",
            "@source '../../vendor/indrahulu/laravel-components/resources/views/**/*.blade.php';",
            "@source './safelist/laravel-components.txt';",
        ];
    }
}

