<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Tests\Feature\Link;

use Illuminate\Support\Facades\Blade;
use Indrahulu\LaravelComponents\Tests\TestCase;

class ValueResolutionTest extends TestCase
{
    public function test_it_defaults_to_hash_href_when_url_is_null_or_empty(): void
    {
        $withNull = Blade::render('<x-comp::link :url="null">Empty</x-comp::link>');
        $withBlank = Blade::render('<x-comp::link url="  ">Empty</x-comp::link>');

        $this->assertStringContainsString('href="#"', $withNull);
        $this->assertStringContainsString('href="#"', $withBlank);
    }

    public function test_it_applies_new_tab_target_and_rel_when_enabled(): void
    {
        $html = Blade::render('<x-comp::link url="/docs" newTab>Docs</x-comp::link>');

        $this->assertStringContainsString('target="_blank"', $html);
        $this->assertStringContainsString('rel="noopener noreferrer"', $html);
    }

    public function test_it_supports_explicit_target_rel_and_download_values(): void
    {
        $html = Blade::render(
            '<x-comp::link url="/export" target="_self" rel="nofollow" download="report.csv">Export</x-comp::link>'
        );

        $this->assertStringContainsString('target="_self"', $html);
        $this->assertStringContainsString('rel="nofollow"', $html);
        $this->assertStringContainsString('download="report.csv"', $html);
    }

    public function test_it_uses_icon_only_mode_only_when_icon_exists(): void
    {
        $withIcon = Blade::render('<x-comp::link url="#" icon="lucide-plus" iconOnly>Add</x-comp::link>');
        $withoutIcon = Blade::render('<x-comp::link url="#" iconOnly>Add</x-comp::link>');

        $this->assertStringContainsString('justify-center p-0', $withIcon);
        $this->assertStringNotContainsString('<span>Add</span>', $withIcon);
        $this->assertStringContainsString('<span>Add</span>', $withoutIcon);
    }
}
