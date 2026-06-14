<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Tests\Feature\Link;

use Illuminate\Support\Facades\Blade;
use Indrahulu\LaravelComponents\Tests\TestCase;

class AttributeForwardingTest extends TestCase
{
    public function test_it_forwards_non_reserved_attributes_to_anchor_element(): void
    {
        $html = Blade::render(
            '<x-comp::link url="/reports" id="report-link" wire:navigate data-track="report">Report</x-comp::link>'
        );

        $this->assertStringContainsString('id="report-link"', $html);
        $this->assertStringContainsString('wire:navigate', $html);
        $this->assertStringContainsString('data-track="report"', $html);
    }

    public function test_it_merges_custom_class_attribute(): void
    {
        $html = Blade::render('<x-comp::link url="#" class="decoration-2">Read More</x-comp::link>');

        $this->assertStringContainsString('decoration-2', $html);
    }
}

