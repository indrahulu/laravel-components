<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Tests\Feature\Card;

use Illuminate\Support\Facades\Blade;
use Indrahulu\LaravelComponents\Tests\TestCase;

class BehaviorFlagsTest extends TestCase
{
    public function test_it_applies_status_variant_and_tone_classes(): void
    {
        $soft = Blade::render('<x-comp::card variant="success" tone="soft">Body</x-comp::card>');
        $strong = Blade::render('<x-comp::card variant="success" tone="strong">Body</x-comp::card>');

        $this->assertStringContainsString('bg-success-soft', $soft);
        $this->assertStringContainsString('var(--success-soft)_62%', $strong);
    }

    public function test_it_uses_default_fallback_for_invalid_variant_and_tone(): void
    {
        $html = Blade::render('<x-comp::card variant="custom" tone="bold">Body</x-comp::card>');

        $this->assertStringContainsString('bg-bg-surface', $html);
        $this->assertStringContainsString('var(--border-default),var(--border-strong),var(--border-default)', $html);
    }

    public function test_it_uses_header_padding_only_when_header_is_present(): void
    {
        $withoutHeader = Blade::render('<x-comp::card>Body</x-comp::card>');
        $withHeader = Blade::render('<x-comp::card title="Summary">Body</x-comp::card>');

        $this->assertStringContainsString('p-5', $withoutHeader);
        $this->assertStringContainsString('px-5 pb-5 pt-4', $withHeader);
    }
}

