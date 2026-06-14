<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Tests\Feature\Select;

use Illuminate\Support\Facades\Blade;
use Indrahulu\LaravelComponents\Tests\TestCase;

class ValueResolutionTest extends TestCase
{
    public function test_it_prioritizes_explicit_value_over_old_input(): void
    {
        $this->app['session']->start();
        $this->app['request']->setLaravelSession($this->app['session.store']);
        $this->app['session']->flashInput(['status' => 'inactive']);

        $html = Blade::render(
            '<x-comp::select name="status" value="active" :options="[\'active\' => \'Active\', \'inactive\' => \'Inactive\']" />'
        );

        $this->assertStringContainsString('<option value="active" selected>', $html);
        $this->assertStringNotContainsString('<option value="inactive" selected>', $html);
    }

    public function test_it_falls_back_to_old_input_when_value_is_null(): void
    {
        $this->app['session']->start();
        $this->app['request']->setLaravelSession($this->app['session.store']);
        $this->app['session']->flashInput(['status' => 'inactive']);

        $html = Blade::render(
            '<x-comp::select name="status" :options="[\'active\' => \'Active\', \'inactive\' => \'Inactive\']" />'
        );

        $this->assertStringContainsString('<option value="inactive" selected>', $html);
    }

    public function test_it_uses_custom_id_when_provided_and_generates_one_when_missing(): void
    {
        $withCustomId = Blade::render('<x-comp::select name="status" id="custom-status-id" :options="[\'a\' => \'Aktif\']" />');
        $withGeneratedId = Blade::render('<x-comp::select name="status" :options="[\'a\' => \'Aktif\']" />');

        $this->assertStringContainsString('id="custom-status-id"', $withCustomId);
        $this->assertMatchesRegularExpression('/id="status-[a-z0-9]+"/', $withGeneratedId);
    }

    public function test_it_normalizes_options_for_associative_and_value_label_array_shape(): void
    {
        $html = Blade::render(
            <<<'BLADE'
            <x-comp::select
                name="status"
                :options="[
                    'active' => 'Active',
                    ['value' => 'inactive', 'label' => 'Inactive'],
                ]"
            />
            BLADE
        );

        $this->assertStringContainsString('<option value="active"', $html);
        $this->assertStringContainsString('Active', $html);
        $this->assertStringContainsString('<option value="inactive"', $html);
        $this->assertStringContainsString('Inactive', $html);
    }
}
