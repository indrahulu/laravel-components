<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Tests\Feature\TableFilter;

use Illuminate\Support\Facades\Blade;
use Indrahulu\LaravelComponents\Tests\TestCase;

class ValueResolutionTest extends TestCase
{
    public function test_it_uses_quick_search_width_md_when_invalid_value_is_provided(): void
    {
        request()->query->replace([]);

        $html = Blade::render(
            <<<'BLADE'
            <x-comp::table-filter
                :modal="['id' => 'modal-user-filter', 'title' => 'Saring Data']"
                :filters="['items' => []]"
                :quick-search="[
                    'enabled' => true,
                    'width' => 'xxl',
                ]"
            />
            BLADE
        );

        $this->assertStringContainsString('w-full sm:w-72', $html);
    }

    public function test_it_ignores_invalid_filter_configuration(): void
    {
        request()->query->replace([]);

        $filters = [
            [
                'key' => 'invalid',
                'label' => 'Invalid',
                'controlType' => 'unknown',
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

        $this->assertStringNotContainsString('flex flex-wrap items-center gap-2', $html);
        $this->assertStringContainsString('vendor/laravel-components/js/table-filter.js', $html);
    }

    public function test_it_sets_quick_search_active_state_from_query(): void
    {
        request()->query->replace([
            'q' => 'martin',
        ]);

        $html = Blade::render(
            <<<'BLADE'
            <x-comp::table-filter
                :modal="['id' => 'modal-user-filter', 'title' => 'Saring Data']"
                :filters="['items' => []]"
                :quick-search="['enabled' => true]"
            />
            BLADE
        );

        $this->assertStringContainsString('value="martin"', $html);
        $this->assertStringContainsString('quick-search', $html);
    }

    public function test_it_preserves_array_and_nested_query_values_for_quick_search_submit(): void
    {
        request()->query->replace([
            'q' => 'martin',
            'scope' => ['active', 'verified'],
            'filters' => [
                'region' => ['timur'],
            ],
            'page' => '3',
        ]);

        $html = Blade::render(
            <<<'BLADE'
            <x-comp::table-filter
                :modal="['id' => 'modal-user-filter', 'title' => 'Saring Data']"
                :filters="['items' => []]"
                :quick-search="['enabled' => true]"
            />
            BLADE
        );

        $this->assertStringContainsString('name="scope[0]" value="active"', $html);
        $this->assertStringContainsString('name="scope[1]" value="verified"', $html);
        $this->assertStringContainsString('name="filters[region][0]" value="timur"', $html);
        $this->assertStringNotContainsString('type="hidden" name="q"', $html);
        $this->assertStringNotContainsString('type="hidden" name="page"', $html);
    }
}
