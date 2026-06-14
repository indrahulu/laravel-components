<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Tests\Feature\Badge;

use Illuminate\Support\Facades\Blade;
use Indrahulu\LaravelComponents\Tests\TestCase;

class AttributeForwardingTest extends TestCase
{
    public function test_it_forwards_attributes_to_wrapper_element(): void
    {
        $html = Blade::render('<x-comp::badge id="status-badge" data-test="status">Active</x-comp::badge>');

        $this->assertStringContainsString('id="status-badge"', $html);
        $this->assertStringContainsString('data-test="status"', $html);
    }

    public function test_it_merges_wrapper_class_with_component_class_map(): void
    {
        $html = Blade::render('<x-comp::badge class="uppercase tracking-wide">active</x-comp::badge>');

        $this->assertStringContainsString('inline-flex items-center gap-1.5 rounded-sm border font-medium leading-none', $html);
        $this->assertStringContainsString('uppercase tracking-wide', $html);
    }
}
