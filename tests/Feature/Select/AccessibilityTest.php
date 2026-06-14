<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Tests\Feature\Select;

use Illuminate\Support\Facades\Blade;
use Indrahulu\LaravelComponents\Tests\TestCase;

class AccessibilityTest extends TestCase
{
    public function test_label_for_attribute_matches_select_id(): void
    {
        $html = Blade::render('<x-comp::select name="status" id="status-id" label="Status" :options="[\'a\' => \'Aktif\']" />');

        $this->assertStringContainsString('for="status-id"', $html);
        $this->assertStringContainsString('id="status-id"', $html);
    }

    public function test_it_uses_aria_label_prop_then_fallback_from_name_when_label_is_missing(): void
    {
        $withAriaLabel = Blade::render('<x-comp::select name="internal_status" ariaLabel="Status Internal" :options="[\'a\' => \'Aktif\']" />');
        $withFallback = Blade::render('<x-comp::select name="internal_status" :options="[\'a\' => \'Aktif\']" />');

        $this->assertStringContainsString('aria-label="Status Internal"', $withAriaLabel);
        $this->assertStringContainsString('aria-label="Internal Status"', $withFallback);
    }

    public function test_it_sets_aria_describedby_for_hint_state(): void
    {
        $html = Blade::render('<x-comp::select name="status" id="status-id" hint="Pilih salah satu" :options="[\'a\' => \'Aktif\']" />');

        $this->assertStringContainsString('aria-describedby="status-id-hint"', $html);
        $this->assertStringContainsString('id="status-id-hint"', $html);
        $this->assertStringNotContainsString('id="status-id-error"', $html);
    }
}
