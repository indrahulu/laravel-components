<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Tests\Feature\Modal;

use Illuminate\Support\Facades\Blade;
use Indrahulu\LaravelComponents\Tests\TestCase;

class ValueResolutionTest extends TestCase
{
    public function test_it_falls_back_to_modal_scroll_mode_when_invalid_value_is_provided(): void
    {
        $html = Blade::render('<x-comp::modal id="m-invalid-scroll" scrollMode="page">Body</x-comp::modal>');

        $this->assertStringContainsString('overflow-hidden', $html);
        $this->assertStringContainsString('max-h-[calc(100vh-12rem)] overflow-y-auto', $html);
    }

    public function test_it_forces_panel_overflow_visible_in_body_scroll_mode(): void
    {
        $html = Blade::render('<x-comp::modal id="m-body-scroll" scrollMode="body">Body</x-comp::modal>');

        $this->assertStringContainsString('overflow-visible', $html);
    }

    public function test_it_enables_panel_overflow_visible_when_allow_panel_overflow_is_true(): void
    {
        $html = Blade::render('<x-comp::modal id="m-panel-overflow" :allowPanelOverflow="true">Body</x-comp::modal>');

        $this->assertStringContainsString('overflow-visible', $html);
    }
}


