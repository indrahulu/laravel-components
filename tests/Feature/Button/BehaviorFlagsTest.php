<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Tests\Feature\Button;

use Illuminate\Support\Facades\Blade;
use Indrahulu\LaravelComponents\Tests\TestCase;

class BehaviorFlagsTest extends TestCase
{
    public function test_it_applies_variant_tone_and_fallback_for_invalid_values(): void
    {
        $soft = Blade::render('<x-comp::button variant="success" tone="soft">Save</x-comp::button>');
        $fallback = Blade::render('<x-comp::button variant="custom" tone="bold">Save</x-comp::button>');

        $this->assertStringContainsString('bg-success-soft text-success', $soft);
        $this->assertStringContainsString('bg-brand text-text-inverse', $fallback);
    }

    public function test_it_applies_size_classes_and_falls_back_to_md_for_invalid_size(): void
    {
        $small = Blade::render('<x-comp::button size="sm">Save</x-comp::button>');
        $large = Blade::render('<x-comp::button size="lg">Save</x-comp::button>');
        $invalid = Blade::render('<x-comp::button size="xl">Save</x-comp::button>');

        $this->assertStringContainsString('h-8 px-3 text-xs', $small);
        $this->assertStringContainsString('h-10 px-4 text-sm', $large);
        $this->assertStringContainsString('h-9 px-3.5 text-sm', $invalid);
    }

    public function test_it_applies_disabled_state_for_disabled_or_loading(): void
    {
        $disabled = Blade::render('<x-comp::button disabled>Save</x-comp::button>');
        $loading = Blade::render('<x-comp::button loading>Save</x-comp::button>');

        $this->assertStringContainsString('disabled', $disabled);
        $this->assertStringContainsString('disabled', $loading);
        $this->assertStringContainsString('aria-busy="true"', $loading);
    }

    public function test_it_applies_icon_only_size_when_icon_only_and_icon_are_provided(): void
    {
        $iconOnly = Blade::render('<x-comp::button size="md" icon="lucide-pencil" iconOnly>Edit</x-comp::button>');
        $withoutIcon = Blade::render('<x-comp::button size="md" iconOnly>Edit</x-comp::button>');

        $this->assertStringContainsString('h-9 w-9 p-0', $iconOnly);
        $this->assertStringContainsString('name="lucide-pencil"', $iconOnly);
        $this->assertStringNotContainsString('h-9 w-9 p-0', $withoutIcon);
    }
}

