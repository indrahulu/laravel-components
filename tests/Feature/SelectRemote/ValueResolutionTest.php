<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Tests\Feature\SelectRemote;

use Illuminate\Support\Facades\Blade;
use Indrahulu\LaravelComponents\Tests\TestCase;

class ValueResolutionTest extends TestCase
{
    public function test_it_prioritizes_explicit_value_over_old_input(): void
    {
        $this->app['session']->start();
        $this->app['request']->setLaravelSession($this->app['session.store']);
        $this->app['session']->flashInput(['unit_id' => 'old-id']);

        $html = Blade::render('<x-comp::select-remote name="unit_id" value="explicit-id" remoteUrl="/api/units" />');

        $this->assertStringContainsString('\u0022selectedValue\u0022:\u0022explicit-id\u0022', $html);
        $this->assertStringNotContainsString('\u0022selectedValue\u0022:\u0022old-id\u0022', $html);
    }

    public function test_it_falls_back_to_old_input_when_value_is_null(): void
    {
        $this->app['session']->start();
        $this->app['request']->setLaravelSession($this->app['session.store']);
        $this->app['session']->flashInput(['unit_id' => 'old-id']);

        $html = Blade::render('<x-comp::select-remote name="unit_id" remoteUrl="/api/units" />');

        $this->assertStringContainsString('\u0022selectedValue\u0022:\u0022old-id\u0022', $html);
    }

    public function test_it_uses_custom_id_when_provided_and_generates_one_when_missing(): void
    {
        $withCustomId = Blade::render('<x-comp::select-remote name="unit_id" id="custom-unit-id" remoteUrl="/api/units" />');
        $withGeneratedId = Blade::render('<x-comp::select-remote name="unit_id" remoteUrl="/api/units" />');

        $this->assertStringContainsString('id="custom-unit-id"', $withCustomId);
        $this->assertMatchesRegularExpression('/id="unit_id-[a-z0-9]+"/', $withGeneratedId);
    }

    public function test_it_normalizes_valid_selected_option_payload_and_rejects_invalid_shape(): void
    {
        $valid = Blade::render(
            '<x-comp::select-remote name="unit_id" remoteUrl="/api/units" :selected-option="[\'value\' => \'10\', \'label\' => \'Unit 10\']" />'
        );
        $invalid = Blade::render(
            '<x-comp::select-remote name="unit_id" remoteUrl="/api/units" :selected-option="[\'value\' => \'10\']" />'
        );

        $this->assertStringContainsString('\u0022selectedOption\u0022:{\u0022value\u0022:\u002210\u0022,\u0022label\u0022:\u0022Unit 10\u0022}', $valid);
        $this->assertStringContainsString('\u0022selectedOption\u0022:null', $invalid);
    }
}

