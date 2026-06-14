<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Tests\Feature\Modal;

use Illuminate\Support\Facades\Blade;
use Indrahulu\LaravelComponents\Tests\TestCase;

class JsIntegrationTest extends TestCase
{
    public function test_it_includes_published_js_asset_and_factory_reference(): void
    {
        $html = Blade::render('<x-comp::modal id="user-modal">Body</x-comp::modal>');

        $this->assertStringContainsString('vendor/laravel-components/js/modal.js', $html);
        $this->assertStringContainsString('window.createLaravelComponentsModal', $html);
    }

    public function test_it_serializes_modal_config_values_for_x_data(): void
    {
        $html = Blade::render(
            '<x-comp::modal id="cfg-modal" :initiallyOpen="true" :closeOnBackdrop="false" :closeOnEscape="false">Body</x-comp::modal>'
        );

        $this->assertStringContainsString('\u0022id\u0022:\u0022cfg-modal\u0022', $html);
        $this->assertStringContainsString('\u0022initiallyOpen\u0022:true', $html);
        $this->assertStringContainsString('\u0022closeOnBackdrop\u0022:false', $html);
        $this->assertStringContainsString('\u0022closeOnEscape\u0022:false', $html);
    }
}

