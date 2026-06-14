<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Tests\Feature\Checkbox;

use Illuminate\Support\Facades\Blade;
use Indrahulu\LaravelComponents\Tests\TestCase;

class AccessibilityTest extends TestCase
{
    public function test_it_uses_aria_label_prop_when_provided(): void
    {
        $html = Blade::render('<x-comp::checkbox name="internal_note" ariaLabel="Internal Note" />');

        $this->assertStringContainsString('aria-label="Internal Note"', $html);
    }

    public function test_it_uses_name_based_aria_label_fallback_when_label_is_missing(): void
    {
        $html = Blade::render('<x-comp::checkbox name="quick_flag" />');

        $this->assertStringContainsString('aria-label="Quick Flag"', $html);
    }

    public function test_it_sets_aria_describedby_for_description(): void
    {
        $html = Blade::render('<x-comp::checkbox name="agree_terms" description="Required before submit" />');

        $this->assertStringContainsString('aria-describedby="', $html);
        $this->assertStringContainsString('-description', $html);
    }
}

