<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Tests\Feature\Link;

use Illuminate\Support\Facades\Blade;
use Indrahulu\LaravelComponents\Tests\TestCase;

class BehaviorFlagsTest extends TestCase
{
    public function test_it_applies_variant_and_tone_with_fallback_for_invalid_values(): void
    {
        $soft = Blade::render('<x-comp::link url="#" variant="danger" tone="soft">Delete</x-comp::link>');
        $fallback = Blade::render('<x-comp::link url="#" variant="custom" tone="bold">Fallback</x-comp::link>');

        $this->assertStringContainsString('hover:text-danger', $soft);
        $this->assertStringContainsString('hover:text-brand', $fallback);
    }

    public function test_it_applies_underline_rules_and_fallback_when_invalid(): void
    {
        $always = Blade::render('<x-comp::link url="#" underline="always">Always</x-comp::link>');
        $never = Blade::render('<x-comp::link url="#" underline="never">Never</x-comp::link>');
        $invalid = Blade::render('<x-comp::link url="#" underline="auto">Invalid</x-comp::link>');

        $this->assertStringContainsString('underline', $always);
        $this->assertStringContainsString('hover:no-underline', $never);
        $this->assertStringContainsString('hover:underline', $invalid);
    }

    public function test_it_applies_disabled_state_attributes_and_classes(): void
    {
        $html = Blade::render('<x-comp::link url="#" disabled>Disabled</x-comp::link>');

        $this->assertStringContainsString('aria-disabled="true"', $html);
        $this->assertStringContainsString('tabindex="-1"', $html);
        $this->assertStringContainsString('pointer-events-none cursor-not-allowed opacity-60', $html);
    }
}

