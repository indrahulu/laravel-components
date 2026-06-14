<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Tests\Feature\TableIndex;

use Carbon\Carbon;
use Illuminate\Support\Facades\Blade;
use Indrahulu\LaravelComponents\Tests\TestCase;

enum TableIndexTestStatus: string
{
    case Active = 'active';

    public function label(): string
    {
        return 'Active';
    }

    public function badgeVariant(): string
    {
        return 'success';
    }

    public function badgeTone(): string
    {
        return 'soft';
    }
}

class FormattingTest extends TestCase
{
    public function test_it_formats_boolean_number_datetime_and_enum_cells(): void
    {
        request()->query->replace([]);

        $rows = [[
            'is_active' => true,
            'total' => 1250,
            'created_at' => Carbon::create(2024, 2, 10, 14, 30, 0),
            'status' => TableIndexTestStatus::Active,
        ]];

        $columns = [
            ['key' => 'is_active', 'label' => 'Active', 'bool' => true],
            ['key' => 'total', 'label' => 'Total', 'number' => true, 'numberPrecision' => 0],
            ['key' => 'created_at', 'label' => 'Created', 'dateTime' => true, 'dateTimeFormat' => 'd-m-Y H:i'],
            ['key' => 'status', 'label' => 'Status', 'enum' => true, 'badge' => true],
        ];

        $html = Blade::render(
            '<x-comp::table-index :data-list="$rows" :data-columns="$columns" />',
            ['rows' => $rows, 'columns' => $columns]
        );

        $this->assertStringContainsString('name="lucide-check"', $html);
        $this->assertStringContainsString('1,250', $html);
        $this->assertStringContainsString('10-02-2024 14:30', $html);
        $this->assertStringContainsString('Active', $html);
    }

    public function test_custom_text_takes_priority_for_display_value(): void
    {
        request()->query->replace([]);

        $rows = [['name' => 'alpha']];
        $columns = [[
            'key' => 'name',
            'label' => 'Name',
            'customText' => static fn (array $row): string => strtoupper((string) $row['name']),
        ]];

        $html = Blade::render(
            '<x-comp::table-index :data-list="$rows" :data-columns="$columns" />',
            ['rows' => $rows, 'columns' => $columns]
        );

        $this->assertStringContainsString('ALPHA', $html);
    }
}

