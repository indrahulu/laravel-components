<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Tests\Feature\Card;

use Illuminate\Support\Facades\Blade;
use Indrahulu\LaravelComponents\Tests\TestCase;

class AccessibilityTest extends TestCase
{
    public function test_it_renders_heading_semantics_when_title_is_present(): void
    {
        $html = Blade::render('<x-comp::card title="Dashboard">Body</x-comp::card>');

        $this->assertStringContainsString('<h3', $html);
        $this->assertStringContainsString('Dashboard', $html);
    }

    public function test_it_keeps_header_hidden_when_header_sources_are_missing(): void
    {
        $html = Blade::render('<x-comp::card>Body</x-comp::card>');

        $this->assertStringNotContainsString('<header', $html);
    }
}

