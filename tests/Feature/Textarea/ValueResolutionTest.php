<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Tests\Feature\Textarea;

use Illuminate\Support\Facades\Blade;
use Indrahulu\LaravelComponents\Tests\TestCase;

class ValueResolutionTest extends TestCase
{
    public function test_it_prioritizes_explicit_value_over_old_input(): void
    {
        $this->app['session']->start();
        $this->app['request']->setLaravelSession($this->app['session.store']);
        $this->app['session']->flashInput(['notes' => 'nilai lama']);

        $html = Blade::render('<x-comp::textarea name="notes" value="nilai explicit" />');

        $this->assertStringContainsString('>nilai explicit</textarea>', $html);
        $this->assertStringNotContainsString('>nilai lama</textarea>', $html);
    }

    public function test_it_falls_back_to_old_input_when_value_is_null(): void
    {
        $this->app['session']->start();
        $this->app['request']->setLaravelSession($this->app['session.store']);
        $this->app['session']->flashInput(['notes' => 'nilai lama']);

        $html = Blade::render('<x-comp::textarea name="notes" />');

        $this->assertStringContainsString('>nilai lama</textarea>', $html);
    }

    public function test_it_uses_custom_id_when_provided_and_generates_one_when_missing(): void
    {
        $withCustomId = Blade::render('<x-comp::textarea name="notes" id="custom-notes-id" />');
        $withGeneratedId = Blade::render('<x-comp::textarea name="notes" />');

        $this->assertStringContainsString('id="custom-notes-id"', $withCustomId);
        $this->assertMatchesRegularExpression('/id="notes-[a-z0-9]+"/', $withGeneratedId);
    }
}
