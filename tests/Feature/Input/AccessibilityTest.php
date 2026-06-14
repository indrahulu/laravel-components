<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Tests\Feature\Input;

use Illuminate\Support\Facades\Blade;
use Indrahulu\LaravelComponents\Tests\TestCase;

class AccessibilityTest extends TestCase
{
    public function test_label_for_attribute_matches_input_id(): void
    {
        $html = Blade::render('<x-comp::input name="email" id="email-id" label="Email" />');

        $this->assertStringContainsString('for="email-id"', $html);
        $this->assertStringContainsString('id="email-id"', $html);
    }

    public function test_it_uses_aria_label_prop_then_fallback_from_name_when_label_is_missing(): void
    {
        $withAriaLabel = Blade::render('<x-comp::input name="internal_note" ariaLabel="Catatan Internal" />');
        $withFallback = Blade::render('<x-comp::input name="internal_note" />');

        $this->assertStringContainsString('aria-label="Catatan Internal"', $withAriaLabel);
        $this->assertStringContainsString('aria-label="Internal Note"', $withFallback);
    }

    public function test_it_sets_aria_describedby_for_hint_state(): void
    {
        $html = Blade::render('<x-comp::input name="email" id="email-id" hint="Masukkan email" />');

        $this->assertStringContainsString('aria-describedby="email-id-hint"', $html);
        $this->assertStringContainsString('id="email-id-hint"', $html);
        $this->assertStringNotContainsString('id="email-id-error"', $html);
    }
}
