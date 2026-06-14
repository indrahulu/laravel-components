<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Tests\Feature\Badge;

use Illuminate\Support\Facades\Blade;
use Indrahulu\LaravelComponents\Tests\TestCase;

class AccessibilityTest extends TestCase
{
    public function test_dot_indicator_is_marked_aria_hidden(): void
    {
        $html = Blade::render('<x-comp::badge dot>Online</x-comp::badge>');

        $this->assertStringContainsString('aria-hidden="true"', $html);
    }

    public function test_icon_is_not_rendered_when_icon_prop_is_empty(): void
    {
        $html = Blade::render('<x-comp::badge :icon="\'  \'">No Icon</x-comp::badge>');

        $this->assertStringNotContainsString('name="', $html);
        $this->assertStringContainsString('No Icon', $html);
    }
}
