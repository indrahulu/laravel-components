<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Tests\Feature\Button;

use Illuminate\Support\Facades\Blade;
use Indrahulu\LaravelComponents\Tests\TestCase;

class AttributeForwardingTest extends TestCase
{
    public function test_it_forwards_non_reserved_attributes_in_button_mode(): void
    {
        $html = Blade::render(
            '<x-comp::button id="save-btn" wire:click="save" data-track="primary">Save</x-comp::button>'
        );

        $this->assertStringContainsString('id="save-btn"', $html);
        $this->assertStringContainsString('wire:click="save"', $html);
        $this->assertStringContainsString('data-track="primary"', $html);
    }

    public function test_it_forwards_non_reserved_attributes_in_link_mode(): void
    {
        $html = Blade::render(
            '<x-comp::button url="/reports" id="report-btn" data-track="report">Open</x-comp::button>'
        );

        $this->assertStringContainsString('id="report-btn"', $html);
        $this->assertStringContainsString('data-track="report"', $html);
    }
}

