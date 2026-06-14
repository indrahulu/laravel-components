<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Tests\Feature\TableIndex;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Gate;
use Indrahulu\LaravelComponents\Tests\TestCase;

class RowActionsTest extends TestCase
{
    public function test_it_renders_allowed_row_actions_and_hides_denied_actions(): void
    {
        request()->query->replace([]);

        Gate::define('table-index-deny', static fn (): bool => false);

        $rows = [['id' => 10, 'name' => 'Alpha']];
        $columns = [['key' => 'name', 'label' => 'Name']];
        $actions = [
            [
                'type' => 'link',
                'text' => 'Detail',
                'icon' => 'lucide-eye',
                'url' => static fn (array $row): string => "/users/{$row['id']}",
            ],
            [
                'type' => 'post',
                'text' => 'Delete',
                'icon' => 'lucide-trash-2',
                'url' => static fn (array $row): string => "/users/{$row['id']}",
                'ability' => 'table-index-deny',
            ],
        ];

        $html = Blade::render(
            '<x-comp::table-index :data-list="$rows" :data-columns="$columns" :row-actions="$actions" />',
            ['rows' => $rows, 'columns' => $columns, 'actions' => $actions]
        );

        $this->assertStringContainsString('Detail', $html);
        $this->assertStringNotContainsString('Delete', $html);
    }

    public function test_it_renders_data_attributes_for_modal_and_post_actions(): void
    {
        request()->query->replace([]);

        $rows = [['id' => 10, 'name' => 'Alpha']];
        $columns = [['key' => 'name', 'label' => 'Name']];
        $actions = [
            [
                'type' => 'modal',
                'text' => 'Edit',
                'icon' => 'lucide-pencil',
                'id' => 'user-edit-modal',
            ],
            [
                'type' => 'post',
                'text' => 'Delete',
                'icon' => 'lucide-trash-2',
                'url' => static fn (array $row): string => "/users/{$row['id']}",
            ],
        ];

        $html = Blade::render(
            '<x-comp::table-index :data-list="$rows" :data-columns="$columns" :row-actions="$actions" />',
            ['rows' => $rows, 'columns' => $columns, 'actions' => $actions]
        );

        $this->assertStringContainsString('data-lc-table-index-modal-trigger="true"', $html);
        $this->assertStringContainsString('data-lc-table-index-post-form="true"', $html);
        $this->assertStringContainsString('data-lc-table-index-post-trigger="true"', $html);
    }
}
