<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Tests\Feature\Link;

use Illuminate\Support\Facades\Blade;
use Indrahulu\LaravelComponents\Tests\TestCase;

class RenderingTest extends TestCase
{
    public function test_it_renders_link_component(): void
    {
        $html = Blade::render('<x-comp::link url="/profile">Profile</x-comp::link>');

        $this->assertStringContainsString('<a', $html);
        $this->assertStringContainsString('href="/profile"', $html);
        $this->assertStringContainsString('<span>Profile</span>', $html);
    }

    public function test_it_renders_icon_when_provided(): void
    {
        $html = Blade::render('<x-comp::link url="/next" icon="lucide-arrow-right">Next</x-comp::link>');

        $this->assertStringContainsString('name="lucide-arrow-right"', $html);
    }
}

