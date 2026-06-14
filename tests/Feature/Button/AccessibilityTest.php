<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Tests\Feature\Button;

use Illuminate\Support\Facades\Blade;
use Indrahulu\LaravelComponents\Tests\TestCase;

class AccessibilityTest extends TestCase
{
    public function test_it_uses_aria_label_prop_when_provided(): void
    {
        $html = Blade::render('<x-comp::button ariaLabel="Simpan">Save</x-comp::button>');

        $this->assertStringContainsString('aria-label="Simpan"', $html);
    }

    public function test_it_resolves_icon_only_aria_label_from_slot_when_missing_prop(): void
    {
        $html = Blade::render('<x-comp::button icon="lucide-trash-2" iconOnly>Delete Item</x-comp::button>');

        $this->assertStringContainsString('aria-label="Delete Item"', $html);
        $this->assertStringContainsString('title="Delete Item"', $html);
    }

    public function test_it_applies_default_icon_only_aria_label_when_slot_and_prop_are_missing(): void
    {
        $html = Blade::render('<x-comp::button icon="lucide-plus" iconOnly></x-comp::button>');

        $this->assertStringContainsString('aria-label="Button"', $html);
    }
}

