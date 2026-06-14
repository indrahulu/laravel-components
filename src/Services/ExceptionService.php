<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Services;

use Illuminate\Database\QueryException;
use Throwable;

class ExceptionService
{
    public function getMessage(Throwable $exception): string
    {
        if ($exception instanceof QueryException) {
            $message = $exception->errorInfo[2] ?? $exception->getMessage();

            if (app()->isProduction()) {
                $message = 'Database error.';
                logger()->warning('Database error: '.$exception->getMessage(), ['exception' => $exception]);
            }

            if (($exception->errorInfo[0] ?? null) === '23000') {
                $message = 'Data sudah digunakan.';
            }

            return $message;
        }

        logger()->warning('Application error: '.$exception->getMessage(), ['exception' => $exception]);

        return app()->isProduction() ? 'Error di Aplikasi.' : $exception->getMessage();
    }
}
