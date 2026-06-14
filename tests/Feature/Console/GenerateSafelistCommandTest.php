<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Tests\Feature\Console;

use Indrahulu\LaravelComponents\Tests\TestCase;

class GenerateSafelistCommandTest extends TestCase
{
    public function test_it_generates_sorted_unique_safelist_file(): void
    {
        config()->set('laravel-components.theme.active', 'custom');
        config()->set('laravel-components.themes.custom', [
            'tokens' => [
                'ring' => 'focus-visible:ring-2 focus-visible:ring-focus-ring',
            ],
            'components' => [
                'button' => [
                    'class' => [
                        'base' => 'inline-flex text-text-primary text-text-primary',
                        'state' => [
                            'disabled' => 'opacity-60',
                        ],
                    ],
                ],
            ],
            'behavior' => [
                'table_index' => [
                    'rows_per_page' => [
                        'options' => [10],
                        'default' => 10,
                    ],
                ],
            ],
        ]);

        $output = base_path('storage/framework/testing/generated-safelist.txt');
        $outputDir = dirname($output);

        if (! is_dir($outputDir)) {
            mkdir($outputDir, 0755, true);
        }

        $this->artisan('laravel-components:generate-safelist', ['--output' => $output])
            ->assertExitCode(0);

        $this->assertFileExists($output);

        $lines = array_values(array_filter(
            array_map('trim', explode("\n", (string) file_get_contents($output))),
            fn (string $line): bool => $line !== ''
        ));

        $sorted = $lines;
        sort($sorted);

        $this->assertSame($sorted, $lines);
        $this->assertSame(array_values(array_unique($lines)), $lines);
        $this->assertContains('inline-flex', $lines);
        $this->assertContains('text-text-primary', $lines);
        $this->assertContains('focus-visible:ring-focus-ring', $lines);
    }
}

