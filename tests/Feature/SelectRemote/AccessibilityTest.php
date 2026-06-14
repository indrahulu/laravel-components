<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Tests\Feature\SelectRemote;

use Illuminate\Support\Facades\Blade;
use Indrahulu\LaravelComponents\Tests\TestCase;

class AccessibilityTest extends TestCase
{
    public function test_label_for_attribute_matches_input_id(): void
    {
        $html = Blade::render('<x-comp::select-remote name="unit_id" id="unit-id" label="Unit" remoteUrl="/api/units" />');

        $this->assertStringContainsString('for="unit-id"', $html);
        $this->assertStringContainsString('id="unit-id"', $html);
    }

    public function test_it_uses_aria_label_prop_then_fallback_from_name_when_label_is_missing(): void
    {
        $withAriaLabel = Blade::render('<x-comp::select-remote name="unit_id" ariaLabel="Pilih Unit" remoteUrl="/api/units" />');
        $withFallback = Blade::render('<x-comp::select-remote name="unit_id" remoteUrl="/api/units" />');

        $this->assertStringContainsString('aria-label="Pilih Unit"', $withAriaLabel);
        $this->assertStringContainsString('aria-label="Unit Id"', $withFallback);
    }

    public function test_it_sets_aria_describedby_for_hint_state(): void
    {
        $html = Blade::render('<x-comp::select-remote name="unit_id" id="unit-id" hint="Pilih salah satu" remoteUrl="/api/units" />');

        $this->assertStringContainsString('aria-describedby="unit-id-hint"', $html);
        $this->assertStringContainsString('id="unit-id-hint"', $html);
        $this->assertStringNotContainsString('id="unit-id-error"', $html);
    }
}

