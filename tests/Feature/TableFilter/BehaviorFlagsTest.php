<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Tests\Feature\TableFilter;

use Illuminate\Support\Facades\Blade;
use Indrahulu\LaravelComponents\Tests\TestCase;

class BehaviorFlagsTest extends TestCase
{
    public function test_it_switches_trigger_state_when_active_filter_exists(): void
    {
        request()->query->replace([
            'status' => 'active',
        ]);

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

        $this->assertStringContainsString('1', $html);
        $this->assertStringContainsString('lucide-sparkles', $html);
    }

    public function test_it_hides_toolbar_when_no_controls_enabled(): void
    {
        request()->query->replace([]);

        $html = Blade::render(
            <<<'BLADE'
            <x-comp::table-filter
                :modal="['id' => 'modal-user-filter', 'title' => 'Saring Data']"
                :filters="['items' => []]"
                :quick-search="['enabled' => false]"
            />
            BLADE
        );

        $this->assertStringNotContainsString('flex flex-wrap items-center gap-2', $html);
        $this->assertStringContainsString('vendor/laravel-components/js/table-filter.js', $html);
    }
}
