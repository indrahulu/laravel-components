<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Tests\Feature\Select;

use Illuminate\Support\Facades\Blade;
use Indrahulu\LaravelComponents\Tests\TestCase;

class BehaviorFlagsTest extends TestCase
{
    public function test_it_applies_required_attribute_and_required_mark(): void
    {
        $html = Blade::render('<x-comp::select name="status" label="Status" required :options="[\'a\' => \'Aktif\']" />');

        $this->assertStringContainsString('required', $html);
        $this->assertStringContainsString('<span class="text-danger">*</span>', $html);
    }

    public function test_it_applies_disabled_attribute(): void
    {
        $html = Blade::render('<x-comp::select name="status" disabled :options="[\'a\' => \'Aktif\']" />');

        $this->assertStringContainsString('disabled', $html);
    }

    public function test_it_applies_size_classes_and_falls_back_to_md_for_invalid_size(): void
    {
        $small = Blade::render('<x-comp::select name="status" size="sm" :options="[\'a\' => \'Aktif\']" />');
        $large = Blade::render('<x-comp::select name="status" size="lg" :options="[\'a\' => \'Aktif\']" />');
        $invalid = Blade::render('<x-comp::select name="status" size="xxl" :options="[\'a\' => \'Aktif\']" />');

        $this->assertStringContainsString('h-8 px-3 text-xs', $small);
        $this->assertStringContainsString('h-10 px-4 text-sm', $large);
        $this->assertStringContainsString('h-9 px-3.5 text-sm', $invalid);
    }

    public function test_it_falls_back_ajax_method_to_get_for_invalid_value(): void
    {
        $invalid = Blade::render(
            '<x-comp::select name="district" :options="[]" listenEvent="region-changed" ajaxUrl="/api/districts" ajaxMethod="patch" />'
        );
        $valid = Blade::render(
            '<x-comp::select name="district" :options="[]" listenEvent="region-changed" ajaxUrl="/api/districts" ajaxMethod="POST" />'
        );

        $this->assertStringContainsString('\u0022ajaxMethod\u0022:\u0022GET\u0022', $invalid);
        $this->assertStringContainsString('\u0022ajaxMethod\u0022:\u0022POST\u0022', $valid);
    }

    public function test_it_applies_default_state_class_when_error_is_not_present(): void
    {
        $html = Blade::render('<x-comp::select name="status" :options="[\'a\' => \'Aktif\']" />');

        $this->assertStringContainsString('border-border-default', $html);
        $this->assertStringNotContainsString('border-danger', $html);
    }
}
