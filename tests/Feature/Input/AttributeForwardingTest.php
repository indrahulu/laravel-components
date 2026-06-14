<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Tests\Feature\Input;

use Illuminate\Support\Facades\Blade;
use Indrahulu\LaravelComponents\Tests\TestCase;

class AttributeForwardingTest extends TestCase
{
    public function test_it_forwards_non_reserved_attributes_to_input_element(): void
    {
        $html = Blade::render(
            '<x-comp::input name="amount" wire:model="amount" autocomplete="off" min="0" step="1" />'
        );

        $this->assertStringContainsString('wire:model="amount"', $html);
        $this->assertStringContainsString('autocomplete="off"', $html);
        $this->assertStringContainsString('min="0"', $html);
        $this->assertStringContainsString('step="1"', $html);
    }

    public function test_it_applies_wrapper_class_and_input_class_on_correct_elements(): void
    {
        $html = Blade::render(
            '<x-comp::input name="amount" class="mt-4 wrapper-custom" inputClass="text-right input-custom" />'
        );

        $this->assertStringContainsString('space-y-1.5 mt-4 wrapper-custom', $html);
        $this->assertStringContainsString('text-right input-custom', $html);
    }
}
