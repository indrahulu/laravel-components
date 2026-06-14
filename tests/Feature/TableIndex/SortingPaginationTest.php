<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Tests\Feature\TableIndex;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Blade;
use Indrahulu\LaravelComponents\Tests\TestCase;

class SortingPaginationTest extends TestCase
{
    public function test_it_applies_sort_query_and_renders_sort_icon_for_active_column(): void
    {
        request()->query->replace([
            'sort' => 'name',
            'dir' => 'asc',
        ]);

        $rows = [['name' => 'Alpha']];
        $columns = [[
            'key' => 'name',
            'label' => 'Name',
            'sortable' => true,
            'sortKey' => 'name',
        ]];

        $html = Blade::render(
            '<x-comp::table-index :data-list="$rows" :data-columns="$columns" />',
            ['rows' => $rows, 'columns' => $columns]
        );

        $this->assertStringContainsString('sort=name', $html);
        $this->assertStringContainsString('dir=desc', $html);
        $this->assertStringContainsString('name="lucide-arrow-down-a-z"', $html);
    }

    public function test_it_renders_numbered_pagination_view_for_length_aware_paginator(): void
    {
        request()->query->replace([]);

        $rows = new LengthAwarePaginator(
            items: [['name' => 'Alpha']],
            total: 2,
            perPage: 1,
            currentPage: 1,
            options: ['path' => 'http://localhost']
        );

        $columns = [
            ['key' => 'name', 'label' => 'Name'],
        ];

        $html = Blade::render(
            '<x-comp::table-index :data-list="$rows" :data-columns="$columns" :pagination="[\'mode\' => \'numbered\']" />',
            ['rows' => $rows, 'columns' => $columns]
        );

        $this->assertStringContainsString('Pagination Navigation', $html);
        $this->assertStringContainsString('Go to page 2', $html);
    }
}
