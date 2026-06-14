<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Tests\Feature\Input;

use Illuminate\Support\Facades\Blade;
use Indrahulu\LaravelComponents\Tests\TestCase;

class ValueResolutionTest extends TestCase
{
    public function test_it_prioritizes_explicit_value_over_old_input(): void
    {
        $this->app['session']->start();
        $this->app['request']->setLaravelSession($this->app['session.store']);
        $this->app['session']->flashInput(['email' => 'old@example.com']);

        $html = Blade::render('<x-comp::input name="email" value="explicit@example.com" />');

        $this->assertStringContainsString('value="explicit@example.com"', $html);
        $this->assertStringNotContainsString('value="old@example.com"', $html);
    }

    public function test_it_falls_back_to_old_input_when_value_is_null(): void
    {
        $this->app['session']->start();
        $this->app['request']->setLaravelSession($this->app['session.store']);
        $this->app['session']->flashInput(['email' => 'old@example.com']);

        $html = Blade::render('<x-comp::input name="email" />');

        $this->assertStringContainsString('value="old@example.com"', $html);
    }

    public function test_it_uses_custom_id_when_provided_and_generates_one_when_missing(): void
    {
        $withCustomId = Blade::render('<x-comp::input name="email" id="custom-email-id" />');
        $withGeneratedId = Blade::render('<x-comp::input name="email" />');

        $this->assertStringContainsString('id="custom-email-id"', $withCustomId);
        $this->assertMatchesRegularExpression('/id="email-[a-z0-9]+"/', $withGeneratedId);
    }
}
