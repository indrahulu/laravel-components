<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Tests\Feature\Link;

use Illuminate\Support\Facades\Blade;
use Indrahulu\LaravelComponents\Tests\TestCase;

class AccessibilityTest extends TestCase
{
    public function test_it_uses_aria_label_prop_when_provided(): void
    {
        $html = Blade::render('<x-comp::link url="#" ariaLabel="Open profile">Profile</x-comp::link>');

        $this->assertStringContainsString('aria-label="Open profile"', $html);
    }

    public function test_it_resolves_icon_only_title_and_aria_label_from_slot(): void
    {
        $html = Blade::render('<x-comp::link url="#" icon="lucide-pencil" iconOnly>Edit Profile</x-comp::link>');

        $this->assertStringContainsString('title="Edit Profile"', $html);
        $this->assertStringContainsString('aria-label="Edit Profile"', $html);
    }

    public function test_it_falls_back_to_default_icon_only_aria_label_when_slot_is_empty(): void
    {
        $html = Blade::render('<x-comp::link url="#" icon="lucide-pencil" iconOnly></x-comp::link>');

        $this->assertStringContainsString('aria-label="Link"', $html);
    }
}

