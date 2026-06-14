<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Tests\Feature\Button;

use Illuminate\Support\Facades\Blade;
use Indrahulu\LaravelComponents\Tests\TestCase;

class RenderingTest extends TestCase
{
    public function test_it_renders_button_component_in_button_mode(): void
    {
        $html = Blade::render('<x-comp::button>Save</x-comp::button>');

        $this->assertStringContainsString('<button', $html);
        $this->assertStringContainsString('type="button"', $html);
        $this->assertStringContainsString('<span>Save</span>', $html);
    }

    public function test_it_renders_link_mode_when_url_is_provided(): void
    {
        $html = Blade::render('<x-comp::button url="/reports">Open Report</x-comp::button>');

        $this->assertStringContainsString('<a', $html);
        $this->assertStringContainsString('href="/reports"', $html);
        $this->assertStringNotContainsString('<button', $html);
    }

    public function test_it_renders_loading_icon_when_loading_is_true(): void
    {
        $html = Blade::render('<x-comp::button loading>Save</x-comp::button>');

        $this->assertStringContainsString('name="lucide-loader-circle"', $html);
        $this->assertStringContainsString('animate-spin', $html);
    }
}

