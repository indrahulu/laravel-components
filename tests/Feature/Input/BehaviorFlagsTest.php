<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Tests\Feature\Input;

use Illuminate\Support\Facades\Blade;
use Indrahulu\LaravelComponents\Tests\TestCase;

class BehaviorFlagsTest extends TestCase
{
    public function test_it_applies_required_attribute_and_required_mark(): void
    {
        $html = Blade::render('<x-comp::input name="email" label="Email" required />');

        $this->assertStringContainsString('required', $html);
        $this->assertStringContainsString('<span class="text-danger">*</span>', $html);
    }

    public function test_it_applies_disabled_and_readonly_attributes(): void
    {
        $html = Blade::render('<x-comp::input name="email" disabled readonly />');

        $this->assertStringContainsString('disabled', $html);
        $this->assertStringContainsString('readonly', $html);
    }

    public function test_it_applies_size_classes_and_falls_back_to_md_for_invalid_size(): void
    {
        $small = Blade::render('<x-comp::input name="small_input" size="sm" />');
        $large = Blade::render('<x-comp::input name="large_input" size="lg" />');
        $invalid = Blade::render('<x-comp::input name="invalid_input" size="xxl" />');

        $this->assertStringContainsString('h-8 px-3 text-xs', $small);
        $this->assertStringContainsString('h-10 px-4 text-sm', $large);
        $this->assertStringContainsString('h-9 px-3.5 text-sm', $invalid);
    }
}
