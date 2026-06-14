<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Tests\Feature\Badge;

use Illuminate\Support\Facades\Blade;
use Indrahulu\LaravelComponents\Tests\TestCase;

class BehaviorFlagsTest extends TestCase
{
    public function test_it_applies_variant_and_tone_combinations(): void
    {
        $soft = Blade::render('<x-comp::badge variant="success" tone="soft">ok</x-comp::badge>');
        $strong = Blade::render('<x-comp::badge variant="success" tone="strong">ok</x-comp::badge>');

        $this->assertStringContainsString('bg-success-soft text-success', $soft);
        $this->assertStringContainsString('bg-success text-text-inverse', $strong);
    }

    public function test_it_falls_back_variant_and_tone_to_default_when_invalid(): void
    {
        $html = Blade::render('<x-comp::badge variant="custom" tone="bold">fallback</x-comp::badge>');

        $this->assertStringContainsString('bg-brand-soft text-text-primary', $html);
    }

    public function test_it_applies_size_classes_and_falls_back_to_md_for_invalid_size(): void
    {
        $small = Blade::render('<x-comp::badge size="sm">small</x-comp::badge>');
        $medium = Blade::render('<x-comp::badge size="md">medium</x-comp::badge>');
        $invalid = Blade::render('<x-comp::badge size="lg">invalid</x-comp::badge>');

        $this->assertStringContainsString('h-5 px-2 text-[11px]', $small);
        $this->assertStringContainsString('h-6 px-2.5 text-xs', $medium);
        $this->assertStringContainsString('h-6 px-2.5 text-xs', $invalid);
    }
}
