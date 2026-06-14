<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Tests\Feature\Button;

use Illuminate\Support\Facades\Blade;
use Indrahulu\LaravelComponents\Tests\TestCase;

class ValueResolutionTest extends TestCase
{
    public function test_it_sets_new_tab_defaults_for_target_and_rel_when_missing(): void
    {
        $html = Blade::render('<x-comp::button url="/docs" newTab>Docs</x-comp::button>');

        $this->assertStringContainsString('target="_blank"', $html);
        $this->assertStringContainsString('rel="noopener noreferrer"', $html);
    }

    public function test_it_uses_provided_target_and_rel_over_defaults(): void
    {
        $html = Blade::render(
            '<x-comp::button url="/docs" newTab target="_self" rel="nofollow">Docs</x-comp::button>'
        );

        $this->assertStringContainsString('target="_self"', $html);
        $this->assertStringContainsString('rel="nofollow"', $html);
        $this->assertStringNotContainsString('rel="noopener noreferrer"', $html);
    }

    public function test_it_resolves_download_attribute_for_boolean_and_string_values(): void
    {
        $booleanDownload = Blade::render('<x-comp::button url="/export" :download="true">Export</x-comp::button>');
        $stringDownload = Blade::render('<x-comp::button url="/export" download="report.csv">Export</x-comp::button>');

        $this->assertStringContainsString('download', $booleanDownload);
        $this->assertStringContainsString('download="report.csv"', $stringDownload);
    }

    public function test_it_falls_back_to_button_type_when_invalid_type_value_is_provided(): void
    {
        $html = Blade::render('<x-comp::button type="dangerous">Save</x-comp::button>');

        $this->assertStringContainsString('type="button"', $html);
    }
}

