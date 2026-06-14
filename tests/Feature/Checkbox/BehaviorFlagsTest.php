<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Tests\Feature\Checkbox;

use Illuminate\Support\Facades\Blade;
use Indrahulu\LaravelComponents\Tests\TestCase;

class BehaviorFlagsTest extends TestCase
{
    public function test_it_applies_required_and_disabled_attributes(): void
    {
        $html = Blade::render('<x-comp::checkbox name="agree_terms" label="Agree Terms" required disabled />');

        $this->assertStringContainsString('required', $html);
        $this->assertStringContainsString('disabled', $html);
        $this->assertStringContainsString('<span class="text-danger">*</span>', $html);
    }

    public function test_it_respects_checked_prop_over_old_input(): void
    {
        $this->app['session']->start();
        $this->app['request']->setLaravelSession($this->app['session.store']);
        $this->app['session']->flashInput(['agree_terms' => '0']);

        $html = Blade::render('<x-comp::checkbox name="agree_terms" value="1" :checked="true" />');

        $this->assertStringContainsString('checked', $html);
    }

    public function test_it_uses_old_input_truthy_value_when_checked_prop_is_null(): void
    {
        $this->app['session']->start();
        $this->app['request']->setLaravelSession($this->app['session.store']);
        $this->app['session']->flashInput(['agree_terms' => 'on']);

        $html = Blade::render('<x-comp::checkbox name="agree_terms" />');

        $this->assertStringContainsString('checked', $html);
    }
}

