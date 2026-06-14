<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Tests\Feature\SelectRemote;

use Illuminate\Support\Facades\Blade;
use Indrahulu\LaravelComponents\Tests\TestCase;

class BehaviorFlagsTest extends TestCase
{
    public function test_it_applies_required_attribute_and_required_mark(): void
    {
        $html = Blade::render('<x-comp::select-remote name="unit_id" label="Unit" required remoteUrl="/api/units" />');

        $this->assertStringContainsString('required', $html);
        $this->assertStringContainsString('<span class="text-danger">*</span>', $html);
    }

    public function test_it_applies_disabled_state_to_component_config(): void
    {
        $html = Blade::render('<x-comp::select-remote name="unit_id" disabled remoteUrl="/api/units" />');

        $this->assertStringContainsString('\u0022staticDisabled\u0022:true', $html);
        $this->assertStringContainsString('x-bind:disabled="isComponentDisabled()"', $html);
    }

    public function test_it_applies_size_classes_and_falls_back_to_md_for_invalid_size(): void
    {
        $small = Blade::render('<x-comp::select-remote name="unit_id" size="sm" remoteUrl="/api/units" />');
        $large = Blade::render('<x-comp::select-remote name="unit_id" size="lg" remoteUrl="/api/units" />');
        $invalid = Blade::render('<x-comp::select-remote name="unit_id" size="xxl" remoteUrl="/api/units" />');

        $this->assertStringContainsString('h-8 px-3 text-xs', $small);
        $this->assertStringContainsString('h-10 px-4 text-sm', $large);
        $this->assertStringContainsString('h-9 px-3.5 text-sm', $invalid);
    }

    public function test_it_falls_back_http_method_to_get_for_invalid_value(): void
    {
        $invalid = Blade::render('<x-comp::select-remote name="unit_id" remoteUrl="/api/units" httpMethod="patch" />');
        $valid = Blade::render('<x-comp::select-remote name="unit_id" remoteUrl="/api/units" httpMethod="POST" />');

        $this->assertStringContainsString('\u0022httpMethod\u0022:\u0022GET\u0022', $invalid);
        $this->assertStringContainsString('\u0022httpMethod\u0022:\u0022POST\u0022', $valid);
    }

    public function test_it_normalizes_numeric_runtime_limits(): void
    {
        $html = Blade::render(
            '<x-comp::select-remote name="unit_id" remoteUrl="/api/units" :min-chars="0" :debounce-ms="10" :max-results="0" :max-visible-options="0" />'
        );

        $this->assertStringContainsString('\u0022minChars\u0022:1', $html);
        $this->assertStringContainsString('\u0022debounceMs\u0022:100', $html);
        $this->assertStringContainsString('\u0022maxResults\u0022:1', $html);
        $this->assertStringContainsString('style="max-height: 2.5rem;"', $html);
    }
}

