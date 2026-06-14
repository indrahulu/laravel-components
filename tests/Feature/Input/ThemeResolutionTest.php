<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Tests\Feature\Input;

use Illuminate\Support\Facades\Blade;
use Indrahulu\LaravelComponents\Tests\TestCase;

class ThemeResolutionTest extends TestCase
{
    public function test_it_falls_back_to_default_theme_when_active_theme_keys_are_missing(): void
    {
        config()->set('laravel-components.theme.active', 'custom');
        config()->set('laravel-components.themes.custom.components.input.class.label', 'custom-input-label');

        $expectedHintClass = (string) config('laravel-components.themes.default.components.input.class.hint');

        $html = Blade::render('<x-comp::input name="email" label="Email" hint="hint" />');

        $this->assertStringContainsString('custom-input-label', $html);
        $this->assertStringContainsString($expectedHintClass, $html);
    }

    public function test_it_ignores_legacy_input_config_path_after_hard_switch(): void
    {
        config()->set('laravel-components.components.input.class.label', 'legacy-input-label');

        $expectedLabelClass = (string) config('laravel-components.themes.default.components.input.class.label');

        $html = Blade::render('<x-comp::input name="email" label="Email" />');

        $this->assertStringNotContainsString('legacy-input-label', $html);
        $this->assertStringContainsString($expectedLabelClass, $html);
    }
}
