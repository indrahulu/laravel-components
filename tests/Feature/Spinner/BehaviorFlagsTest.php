<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Tests\Feature\Spinner;

use Illuminate\Support\Facades\Blade;
use Indrahulu\LaravelComponents\Tests\TestCase;

class BehaviorFlagsTest extends TestCase
{
    public function test_it_applies_size_classes_and_falls_back_to_md_for_invalid_size(): void
    {
        $small = Blade::render('<x-comp::spinner size="sm" />');
        $large = Blade::render('<x-comp::spinner size="lg" />');
        $invalid = Blade::render('<x-comp::spinner size="xxl" />');

        $this->assertStringContainsString('h-4 w-4 border-2', $small);
        $this->assertStringContainsString('h-7 w-7 border-[3px]', $large);
        $this->assertStringContainsString('h-5 w-5 border-2', $invalid);
    }

    public function test_it_applies_variant_classes_and_falls_back_to_primary_for_invalid_variant(): void
    {
        $success = Blade::render('<x-comp::spinner variant="success" />');
        $invalid = Blade::render('<x-comp::spinner variant="rainbow" />');

        $this->assertStringContainsString('text-success', $success);
        $this->assertStringContainsString('text-brand', $invalid);
    }

    public function test_it_uses_inline_or_default_container_classes_based_on_inline_flag(): void
    {
        $inline = Blade::render('<x-comp::spinner :inline="true" />');
        $default = Blade::render('<x-comp::spinner />');

        $this->assertStringContainsString('inline-flex items-center gap-2 align-middle', $inline);
        $this->assertStringContainsString('flex w-fit items-center gap-2', $default);
    }
}
