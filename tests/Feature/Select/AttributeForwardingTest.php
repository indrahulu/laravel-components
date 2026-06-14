<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Tests\Feature\Select;

use Illuminate\Support\Facades\Blade;
use Indrahulu\LaravelComponents\Tests\TestCase;

class AttributeForwardingTest extends TestCase
{
    public function test_it_forwards_non_reserved_attributes_to_select_element(): void
    {
        $html = Blade::render(
            '<x-comp::select name="status" :options="[\'a\' => \'Aktif\']" wire:model="status" data-test="status-select" autofocus />'
        );

        $this->assertStringContainsString('wire:model="status"', $html);
        $this->assertStringContainsString('data-test="status-select"', $html);
        $this->assertStringContainsString('autofocus', $html);
    }

    public function test_it_applies_wrapper_class_select_class_and_icon_class_on_correct_elements(): void
    {
        $html = Blade::render(
            '<x-comp::select name="status" :options="[\'a\' => \'Aktif\']" class="mt-4 wrapper-custom" selectClass="text-right select-custom" iconClass="icon-custom" />'
        );

        $this->assertStringContainsString('space-y-1.5 mt-4 wrapper-custom', $html);
        $this->assertStringContainsString('text-right select-custom', $html);
        $this->assertStringContainsString('h-4 w-4 icon-custom', $html);
    }
}
