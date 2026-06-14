<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Tests\Feature\Modal;

use Illuminate\Support\Facades\Blade;
use Indrahulu\LaravelComponents\Tests\TestCase;

class BehaviorFlagsTest extends TestCase
{
    public function test_it_applies_size_classes_and_falls_back_to_md_for_invalid_size(): void
    {
        $small = Blade::render('<x-comp::modal id="m-sm" size="sm">Body</x-comp::modal>');
        $large = Blade::render('<x-comp::modal id="m-lg" size="lg">Body</x-comp::modal>');
        $invalid = Blade::render('<x-comp::modal id="m-xl" size="xl">Body</x-comp::modal>');

        $this->assertStringContainsString('max-w-md', $small);
        $this->assertStringContainsString('max-w-4xl', $large);
        $this->assertStringContainsString('max-w-2xl', $invalid);
    }

    public function test_it_resolves_scroll_mode_for_modal_and_body_modes(): void
    {
        $modal = Blade::render('<x-comp::modal id="m-modal" scrollMode="modal">Body</x-comp::modal>');
        $body = Blade::render('<x-comp::modal id="m-body" scrollMode="body">Body</x-comp::modal>');

        $this->assertStringContainsString('overflow-hidden', $modal);
        $this->assertStringContainsString('max-h-[calc(100vh-12rem)] overflow-y-auto', $modal);
        $this->assertStringContainsString('overflow-y-auto', $body);
        $this->assertStringContainsString('max-h-none overflow-visible', $body);
    }

    public function test_it_hides_close_button_when_show_close_button_is_false(): void
    {
        $html = Blade::render('<x-comp::modal id="m-hide-close" :showCloseButton="false">Body</x-comp::modal>');

        $this->assertStringNotContainsString('Tutup modal', $html);
    }
}


