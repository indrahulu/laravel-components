<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Tests\Feature\Badge;

use Illuminate\Support\Facades\Blade;
use Indrahulu\LaravelComponents\Tests\TestCase;

class RenderingTest extends TestCase
{
    public function test_it_renders_badge_component(): void
    {
        $html = Blade::render('<x-comp::badge>Active</x-comp::badge>');

        $this->assertStringContainsString('<span', $html);
        $this->assertStringContainsString('Active', $html);
    }

    public function test_it_renders_dot_and_icon_when_provided(): void
    {
        $html = Blade::render('<x-comp::badge dot icon="lucide-info">Info</x-comp::badge>');

        $this->assertStringContainsString('aria-hidden="true"', $html);
        $this->assertStringContainsString('name="lucide-info"', $html);
        $this->assertStringContainsString('Info', $html);
    }
}
