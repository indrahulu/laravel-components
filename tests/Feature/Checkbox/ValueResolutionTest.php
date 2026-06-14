<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Tests\Feature\Checkbox;

use Illuminate\Support\Facades\Blade;
use Indrahulu\LaravelComponents\Tests\TestCase;

class ValueResolutionTest extends TestCase
{
    public function test_it_uses_custom_id_when_provided_and_generates_one_when_missing(): void
    {
        $withCustomId = Blade::render('<x-comp::checkbox name="agree_terms" id="agree-terms-id" />');
        $withGeneratedId = Blade::render('<x-comp::checkbox name="agree_terms" />');

        $this->assertStringContainsString('id="agree-terms-id"', $withCustomId);
        $this->assertMatchesRegularExpression('/id="agree_terms-[a-z0-9]+"/', $withGeneratedId);
    }

    public function test_it_resolves_checked_from_old_array_value(): void
    {
        $this->app['session']->start();
        $this->app['request']->setLaravelSession($this->app['session.store']);
        $this->app['session']->flashInput(['preferences' => ['email', 'sms']]);

        $html = Blade::render('<x-comp::checkbox name="preferences" value="sms" />');

        $this->assertStringContainsString('checked', $html);
    }

    public function test_it_falls_back_loading_target_to_wire_target_attribute(): void
    {
        $html = Blade::render('<x-comp::checkbox name="agree_terms" wire:target="submitForm" />');

        $this->assertStringContainsString('wire:target="submitForm"', $html);
    }
}

