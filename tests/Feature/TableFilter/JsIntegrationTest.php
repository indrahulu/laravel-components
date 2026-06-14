<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Tests\Feature\TableFilter;

use Illuminate\Support\Facades\Blade;
use Indrahulu\LaravelComponents\Tests\TestCase;

class JsIntegrationTest extends TestCase
{
    public function test_it_includes_published_js_asset_and_factory_reference(): void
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
            @stack('modals')
            BLADE
            ,
            ['filters' => $filters]
        );

        $this->assertStringContainsString('vendor/laravel-components/js/table-filter.js', $html);
        $this->assertStringContainsString('window.createLaravelComponentsTableFilterForm', $html);
    }

    public function test_it_pushes_filter_modal_to_modals_stack(): void
    {
        request()->query->replace([]);

        $filters = [
            [
                'key' => 'status',
                'label' => 'Status',
                'controlType' => 'select',
                'controlOptions' => [
                    'options' => ['active' => 'Active', 'inactive' => 'Inactive'],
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
            @stack('modals')
            BLADE,
            ['filters' => $filters]
        );

        $this->assertStringContainsString('modal-user-filter-filter-form', $html);
        $this->assertStringContainsString('table-filter:modal-closed', $html);
    }

    public function test_it_preserves_array_and_nested_query_values_in_modal_submit(): void
    {
        request()->query->replace([
            'status' => 'active',
            'scope' => ['admin', 'editor'],
            'filters' => [
                'region' => ['timur'],
            ],
            'page' => '2',
        ]);

        $filters = [
            [
                'key' => 'status',
                'label' => 'Status',
                'controlType' => 'select',
                'controlOptions' => [
                    'options' => ['active' => 'Active', 'inactive' => 'Inactive'],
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
            @stack('modals')
            BLADE,
            ['filters' => $filters]
        );

        $this->assertStringContainsString('name="scope[0]"', $html);
        $this->assertStringContainsString('name="scope[1]"', $html);
        $this->assertStringContainsString('name="filters[region][0]"', $html);
        $this->assertStringContainsString('value="admin"', $html);
        $this->assertStringContainsString('value="editor"', $html);
        $this->assertStringContainsString('value="timur"', $html);
        $this->assertStringNotContainsString('type="hidden" name="status"', $html);
        $this->assertStringNotContainsString('type="hidden" name="page"', $html);
    }
}
