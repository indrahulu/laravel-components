<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Tests\Feature\Textarea;

use Illuminate\Support\Facades\Blade;
use Indrahulu\LaravelComponents\Tests\TestCase;

class BehaviorFlagsTest extends TestCase
{
    public function test_it_applies_required_attribute_and_required_mark(): void
    {
        $html = Blade::render('<x-comp::textarea name="notes" label="Catatan" required />');

        $this->assertStringContainsString('required', $html);
        $this->assertStringContainsString('<span class="text-danger">*</span>', $html);
    }

    public function test_it_applies_disabled_and_readonly_attributes(): void
    {
        $html = Blade::render('<x-comp::textarea name="notes" disabled readonly />');

        $this->assertStringContainsString('disabled', $html);
        $this->assertStringContainsString('readonly', $html);
    }

    public function test_it_applies_size_classes_and_falls_back_to_md_for_invalid_size(): void
    {
        $small = Blade::render('<x-comp::textarea name="small_notes" size="sm" />');
        $large = Blade::render('<x-comp::textarea name="large_notes" size="lg" />');
        $invalid = Blade::render('<x-comp::textarea name="invalid_notes" size="xxl" />');

        $this->assertStringContainsString('px-3 py-1.5 text-xs', $small);
        $this->assertStringContainsString('px-4 py-2.5 text-sm', $large);
        $this->assertStringContainsString('px-3.5 py-2 text-sm', $invalid);
    }
}
