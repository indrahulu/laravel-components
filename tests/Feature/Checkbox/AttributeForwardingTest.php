<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Tests\Feature\Checkbox;

use Illuminate\Support\Facades\Blade;
use Indrahulu\LaravelComponents\Tests\TestCase;

class AttributeForwardingTest extends TestCase
{
    public function test_it_forwards_non_reserved_attributes_to_input(): void
    {
        $html = Blade::render(
            '<x-comp::checkbox name="agree_terms" wire:model="agree_terms" data-testid="agree-terms" form="profile-form" />'
        );

        $this->assertStringContainsString('wire:model="agree_terms"', $html);
        $this->assertStringContainsString('data-testid="agree-terms"', $html);
        $this->assertStringContainsString('form="profile-form"', $html);
    }

    public function test_it_applies_component_class_to_wrapper(): void
    {
        $html = Blade::render('<x-comp::checkbox name="agree_terms" class="mt-4 wrapper-custom" />');

        $this->assertStringContainsString('space-y-1.5 mt-4 wrapper-custom', $html);
    }
}

