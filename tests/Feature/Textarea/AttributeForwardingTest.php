<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Tests\Feature\Textarea;

use Illuminate\Support\Facades\Blade;
use Indrahulu\LaravelComponents\Tests\TestCase;

class AttributeForwardingTest extends TestCase
{
    public function test_it_forwards_non_reserved_attributes_to_textarea_element(): void
    {
        $html = Blade::render(
            '<x-comp::textarea name="notes" wire:model="notes" maxlength="500" autocomplete="off" />'
        );

        $this->assertStringContainsString('wire:model="notes"', $html);
        $this->assertStringContainsString('maxlength="500"', $html);
        $this->assertStringContainsString('autocomplete="off"', $html);
    }

    public function test_it_applies_wrapper_class_and_textarea_class_on_correct_elements(): void
    {
        $html = Blade::render(
            '<x-comp::textarea name="notes" class="mt-4 wrapper-custom" textareaClass="font-mono textarea-custom" />'
        );

        $this->assertStringContainsString('space-y-1.5 mt-4 wrapper-custom', $html);
        $this->assertStringContainsString('font-mono textarea-custom', $html);
    }
}
