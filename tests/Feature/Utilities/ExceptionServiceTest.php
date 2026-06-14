<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Tests\Feature\Utilities;

use Illuminate\Database\QueryException;
use Indrahulu\LaravelComponents\Services\ExceptionService;
use Indrahulu\LaravelComponents\Tests\TestCase;
use RuntimeException;

class ExceptionServiceTest extends TestCase
{
    public function test_it_returns_original_message_for_non_query_exception_outside_production(): void
    {
        $service = new ExceptionService;

        $message = $service->getMessage(new RuntimeException('Boom'));

        $this->assertSame('Boom', $message);
    }

    public function test_it_returns_constraint_violation_message_for_23000_query_exception(): void
    {
        $service = new ExceptionService;
        $exception = new QueryException('sqlite', 'insert into users values (?)', [], new RuntimeException('SQL error'));
        $exception->errorInfo = ['23000', null, 'Integrity constraint violation'];

        $message = $service->getMessage($exception);

        $this->assertSame('Data sudah digunakan.', $message);
    }

    public function test_it_returns_database_error_message_for_query_exception_in_production(): void
    {
        $service = new ExceptionService;
        $exception = new QueryException('sqlite', 'select * from users', [], new RuntimeException('SQL error'));
        $exception->errorInfo = ['HY000', null, 'General SQL error'];

        $this->app->instance('env', 'production');

        $message = $service->getMessage($exception);

        $this->assertSame('Database error.', $message);

        $this->app->instance('env', 'testing');
    }
}
