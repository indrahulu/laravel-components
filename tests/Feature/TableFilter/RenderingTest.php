<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Tests\Feature\TableFilter;

use Illuminate\Support\Facades\Blade;
use Indrahulu\LaravelComponents\Tests\TestCase;

class RenderingTest extends TestCase
{
    public function test_it_renders_quick_search_toolbar_when_enabled(): void
    {
        request()->query->replace([]);

        $html = Blade::render(
            <<<'BLADE'
            <x-comp::table-filter
                :modal="['id' => 'modal-user-filter', 'title' => 'Saring Data']"
                :filters="['items' => []]"
                :quick-search="['enabled' => true]"
            />
            BLADE
        );

        $this->assertStringContainsString('name="q"', $html);
        $this->assertStringContainsString('aria-label="Pencarian cepat"', $html);
    }

    public function test_it_renders_filter_trigger_when_valid_filters_exist(): void
    {
        request()->query->replace([]);

        $filters = [
            [
                'key' => 'status',
                'label' => 'Status',
                'controlType' => 'select',
                'controlOptions' => [
                    'options' => ['active' => 'Active'],
                ],
            ],
        ];

        $html = Blade::render(
            <<<'BLADE'
            <x-comp::table-filter
                :modal="['id' => 'modal-user-filter', 'title' => 'Saring Data']"
                :filters="['items' => $filters]"
                :quick-search="['enabled' => false]"
            />
            BLADE,
            ['filters' => $filters]
        );

        $this->assertStringContainsString('Saring', $html);
        $this->assertStringContainsString('modal:open', $html);
    }

    public function test_it_forwards_attributes_to_toolbar_wrapper(): void
    {
        request()->query->replace([]);

        $html = Blade::render(
            <<<'BLADE'
            <x-comp::table-filter
                class="custom-toolbar"
                data-testid="table-filter-toolbar"
                :modal="['id' => 'modal-user-filter', 'title' => 'Saring Data']"
                :filters="['items' => []]"
                :quick-search="['enabled' => true]"
            />
            BLADE
        );

        $this->assertStringContainsString('custom-toolbar', $html);
        $this->assertStringContainsString('data-testid="table-filter-toolbar"', $html);
        $this->assertStringContainsString('flex flex-wrap items-center gap-2', $html);
    }
}
