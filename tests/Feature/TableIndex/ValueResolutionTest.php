<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Tests\Feature\TableIndex;

use Illuminate\Pagination\LengthAwarePaginator;
use Indrahulu\LaravelComponents\Tests\TestCase;
use Indrahulu\LaravelComponents\View\Components\TableIndex;

class ValueResolutionTest extends TestCase
{
    public function test_it_uses_rows_per_page_values_from_package_config(): void
    {
        config()->set('laravel-components.themes.default.behavior.table_index.rows_per_page.options', [15, 30]);
        config()->set('laravel-components.themes.default.behavior.table_index.rows_per_page.default', 30);
        request()->query->replace([]);

        $component = new TableIndex(
            dataList: new LengthAwarePaginator([['name' => 'Alpha']], 1, 30, 1, ['path' => 'http://localhost']),
            dataColumns: [['key' => 'name', 'label' => 'Name']]
        );

        $this->assertSame([15, 30], $component->resolvedRowsPerPageOptions);
        $this->assertSame(30, $component->activeRowsPerPage);
    }

    public function test_it_uses_query_rows_when_value_is_allowed(): void
    {
        config()->set('laravel-components.themes.default.behavior.table_index.rows_per_page.options', [10, 25, 50]);
        config()->set('laravel-components.themes.default.behavior.table_index.rows_per_page.default', 10);
        request()->query->replace(['rows' => '25']);

        $component = new TableIndex(
            dataList: new LengthAwarePaginator([['name' => 'Alpha']], 1, 25, 1, ['path' => 'http://localhost']),
            dataColumns: [['key' => 'name', 'label' => 'Name']]
        );

        $this->assertSame(25, $component->activeRowsPerPage);
    }

    public function test_it_prioritizes_theme_rows_per_page_config_over_legacy_utilities_path(): void
    {
        config()->set('laravel-components.themes.default.behavior.table_index.rows_per_page.options', [15]);
        config()->set('laravel-components.themes.default.behavior.table_index.rows_per_page.default', 15);
        config()->set('laravel-components.components.table_index.rows_per_page.options', [99]);
        config()->set('laravel-components.components.table_index.rows_per_page.default', 99);
        config()->set('laravel-components.utilities.index.rows_per_page.options', [99]);
        config()->set('laravel-components.utilities.index.rows_per_page.default', 99);
        request()->query->replace([]);

        $component = new TableIndex(
            dataList: new LengthAwarePaginator([['name' => 'Alpha']], 1, 15, 1, ['path' => 'http://localhost']),
            dataColumns: [['key' => 'name', 'label' => 'Name']]
        );

        $this->assertSame([15], $component->resolvedRowsPerPageOptions);
        $this->assertSame(15, $component->activeRowsPerPage);
    }

    public function test_it_uses_legacy_utilities_rows_per_page_config_as_fallback_when_theme_behavior_is_missing(): void
    {
        config()->set('laravel-components.themes.default.behavior.table_index.rows_per_page.options', null);
        config()->set('laravel-components.themes.default.behavior.table_index.rows_per_page.default', null);
        config()->set('laravel-components.utilities.index.rows_per_page.options', [12, 24]);
        config()->set('laravel-components.utilities.index.rows_per_page.default', 24);
        request()->query->replace([]);

        $component = new TableIndex(
            dataList: new LengthAwarePaginator([['name' => 'Alpha']], 1, 24, 1, ['path' => 'http://localhost']),
            dataColumns: [['key' => 'name', 'label' => 'Name']]
        );

        $this->assertSame([12, 24], $component->resolvedRowsPerPageOptions);
        $this->assertSame(24, $component->activeRowsPerPage);
    }
}
