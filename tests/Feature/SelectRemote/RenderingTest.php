<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Tests\Feature\SelectRemote;

use Illuminate\Support\Facades\Blade;
use Indrahulu\LaravelComponents\Tests\TestCase;

class RenderingTest extends TestCase
{
    public function test_it_renders_select_remote_component(): void
    {
        $html = Blade::render('<x-comp::select-remote name="unit_id" remoteUrl="/api/units" />');

        $this->assertStringContainsString('type="hidden"', $html);
        $this->assertStringContainsString('name="unit_id"', $html);
        $this->assertStringContainsString('aria-haspopup="listbox"', $html);
    }

    public function test_it_renders_label_and_hint_when_provided(): void
    {
        $html = Blade::render(
            '<x-comp::select-remote name="unit_id" label="Unit" hint="Pilih unit aktif" remoteUrl="/api/units" />'
        );

        $this->assertStringContainsString('<label', $html);
        $this->assertStringContainsString('Unit', $html);
        $this->assertStringContainsString('Pilih unit aktif', $html);
    }

    public function test_it_includes_published_js_asset_and_factory_reference(): void
    {
        $html = Blade::render('<x-comp::select-remote name="unit_id" remoteUrl="/api/units" />');

        $this->assertStringContainsString('vendor/laravel-components/js/select-remote.js', $html);
        $this->assertStringContainsString('window.createLaravelComponentsSelectRemote', $html);
    }

    public function test_it_uses_resolved_default_search_placeholder(): void
    {
        $html = Blade::render('<x-comp::select-remote name="unit_id" remoteUrl="/api/units" />');

        $this->assertStringContainsString('placeholder="Ketik untuk mencari..."', $html);
    }
}

