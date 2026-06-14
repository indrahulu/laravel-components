<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Tests\Feature\Card;

use Illuminate\Support\Facades\Blade;
use Indrahulu\LaravelComponents\Tests\TestCase;

class AttributeForwardingTest extends TestCase
{
    public function test_it_forwards_wrapper_attributes(): void
    {
        $html = Blade::render(
            '<x-comp::card id="summary-card" data-testid="summary" wire:key="card-1">Body</x-comp::card>'
        );

        $this->assertStringContainsString('id="summary-card"', $html);
        $this->assertStringContainsString('data-testid="summary"', $html);
        $this->assertStringContainsString('wire:key="card-1"', $html);
    }

    public function test_it_merges_custom_wrapper_class(): void
    {
        $html = Blade::render('<x-comp::card class="ring-1 ring-brand">Body</x-comp::card>');

        $this->assertStringContainsString('ring-1 ring-brand', $html);
    }
}

