<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Tests\Feature\TableIndex;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Blade;
use Indrahulu\LaravelComponents\Tests\TestCase;

class RenderingTest extends TestCase
{
    public function test_it_renders_table_headers_and_rows(): void
    {
        request()->query->replace([]);

        $rows = collect([
            ['id' => 1, 'name' => 'Alpha'],
        ]);

        $columns = [
            ['key' => 'name', 'label' => 'Name'],
        ];

        $html = Blade::render(
            '<x-comp::table-index :data-list="$rows" :data-columns="$columns" />',
            ['rows' => $rows, 'columns' => $columns]
        );

        $this->assertStringContainsString('<table', $html);
        $this->assertStringContainsString('Name', $html);
        $this->assertStringContainsString('Alpha', $html);
        $this->assertStringContainsString('1 dari 1', $html);
    }

    public function test_it_renders_empty_state_when_collection_is_empty(): void
    {
        request()->query->replace([]);

        $rows = new Collection;
        $columns = [
            ['key' => 'name', 'label' => 'Name'],
        ];

        $html = Blade::render(
            '<x-comp::table-index :data-list="$rows" :data-columns="$columns" :layout="[\'emptyText\' => \'No rows\']" />',
            ['rows' => $rows, 'columns' => $columns]
        );

        $this->assertStringContainsString('No rows', $html);
    }

    public function test_it_uses_table_index_class_map_from_theme_config(): void
    {
        request()->query->replace([]);
        config()->set('laravel-components.themes.default.components.table_index.class.table_wrapper', 'overflow-x-auto custom-table-wrap');

        $rows = collect([
            ['id' => 1, 'name' => 'Alpha'],
        ]);

        $columns = [
            ['key' => 'name', 'label' => 'Name'],
        ];

        $html = Blade::render(
            '<x-comp::table-index :data-list="$rows" :data-columns="$columns" />',
            ['rows' => $rows, 'columns' => $columns]
        );

        $this->assertStringContainsString('custom-table-wrap', $html);
    }
}
