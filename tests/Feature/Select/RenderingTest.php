<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Tests\Feature\Select;

use Illuminate\Support\Facades\Blade;
use Indrahulu\LaravelComponents\Tests\TestCase;

class RenderingTest extends TestCase
{
    public function test_it_renders_select_component(): void
    {
        $html = Blade::render('<x-comp::select name="status" :options="[\'active\' => \'Active\']" />');

        $this->assertStringContainsString('<select', $html);
        $this->assertStringContainsString('name="status"', $html);
        $this->assertStringContainsString('<option value="active"', $html);
    }

    public function test_it_renders_basic_select_attributes(): void
    {
        $html = Blade::render(
            '<x-comp::select name="status" placeholder="Pilih status" :options="[\'a\' => \'Aktif\']" />'
        );

        $this->assertStringContainsString('<option value="">Pilih status</option>', $html);
    }

    public function test_it_renders_label_and_hint_when_provided(): void
    {
        $html = Blade::render(
            '<x-comp::select name="status" label="Status" hint="Pilih status data" :options="[\'a\' => \'Aktif\']" />'
        );

        $this->assertStringContainsString('<label', $html);
        $this->assertStringContainsString('Status', $html);
        $this->assertStringContainsString('Pilih status data', $html);
    }

    public function test_it_includes_published_js_asset_and_factory_reference(): void
    {
        $html = Blade::render('<x-comp::select name="status" :options="[\'a\' => \'Aktif\']" />');

        $this->assertStringContainsString('vendor/laravel-components/js/select-cascade.js', $html);
        $this->assertStringContainsString('window.createLaravelComponentsSelectCascade', $html);
    }
}
