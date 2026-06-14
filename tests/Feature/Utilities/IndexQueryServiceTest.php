<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Tests\Feature\Utilities;

use Illuminate\Database\ConnectionInterface;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Query\Builder as BaseBuilder;
use Illuminate\Database\SQLiteConnection;
use Indrahulu\LaravelComponents\Services\IndexQueryService;
use Indrahulu\LaravelComponents\Tests\TestCase;
use PDO;

class IndexQueryServiceTest extends TestCase
{
    public function test_it_resolves_rows_per_page_from_utilities_config(): void
    {
        config()->set('laravel-components.utilities.index.rows_per_page.options', [10, 25, 50]);
        config()->set('laravel-components.utilities.index.rows_per_page.default', 25);

        $service = new IndexQueryService;

        $this->assertSame(50, $service->resolveRowsPerPage('50'));
        $this->assertSame(25, $service->resolveRowsPerPage('999'));
    }

    public function test_it_falls_back_to_internal_rows_per_page_when_utilities_config_is_invalid(): void
    {
        config()->set('laravel-components.utilities.index.rows_per_page.options', [0, -5]);
        config()->set('laravel-components.utilities.index.rows_per_page.default', 99);

        $service = new IndexQueryService;

        $this->assertSame(10, $service->resolveRowsPerPage('10'));
        $this->assertSame(5, $service->resolveRowsPerPage('999'));
    }

    public function test_it_applies_case_insensitive_order_to_query(): void
    {
        $service = new IndexQueryService;
        $query = $this->newEloquentBuilder();
        $query->from('users');

        $service->applyCaseInsensitiveOrder($query, 'name', 'desc');

        $this->assertStringContainsString(
            "LOWER(COALESCE(\"name\", '')) desc",
            $query->toSql()
        );
    }

    public function test_it_resolves_sort_direction_and_filter_text(): void
    {
        $service = new IndexQueryService;

        $this->assertSame('desc', $service->resolveSortDirection('desc'));
        $this->assertSame('asc', $service->resolveSortDirection('random'));
        $this->assertSame('keyword', $service->resolveFilterText('  keyword  '));
        $this->assertNull($service->resolveFilterText('   '));
    }

    private function newEloquentBuilder(): EloquentBuilder
    {
        $connection = $this->newSqliteConnection();
        $query = new BaseBuilder(
            $connection,
            $connection->getQueryGrammar(),
            $connection->getPostProcessor()
        );

        return new EloquentBuilder($query);
    }

    private function newSqliteConnection(): ConnectionInterface
    {
        return new SQLiteConnection(new PDO('sqlite::memory:'));
    }
}
