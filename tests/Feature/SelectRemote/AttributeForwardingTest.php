<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Tests\Feature\SelectRemote;

use Illuminate\Support\Facades\Blade;
use Indrahulu\LaravelComponents\Tests\TestCase;

class AttributeForwardingTest extends TestCase
{
    public function test_it_forwards_non_reserved_attributes_to_hidden_input(): void
    {
        $html = Blade::render(
            '<x-comp::select-remote name="unit_id" remoteUrl="/api/units" wire:model="unitId" data-test="unit-remote" />'
        );

        $this->assertStringContainsString('wire:model="unitId"', $html);
        $this->assertStringContainsString('data-test="unit-remote"', $html);
    }

    public function test_it_applies_wrapper_class_and_wire_key_on_wrapper(): void
    {
        $html = Blade::render(
            '<x-comp::select-remote name="unit_id" remoteUrl="/api/units" class="mt-4 wrapper-custom" wire:key="remote-key-1" />'
        );

        $this->assertStringContainsString('space-y-1.5 mt-4 wrapper-custom', $html);
        $this->assertStringContainsString('wire:key="remote-key-1"', $html);
    }

    public function test_reserved_wire_key_is_not_forwarded_to_hidden_input(): void
    {
        $html = Blade::render(
            '<x-comp::select-remote name="unit_id" remoteUrl="/api/units" wire:key="remote-key-reserved" />'
        );

        $this->assertStringContainsString('wire:key="remote-key-reserved"', $html);
        $this->assertSame(1, substr_count($html, 'wire:key="remote-key-reserved"'));
    }
}

