<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Concerns;

trait ResolvesTrimmedStrings
{
    protected function resolveTrimmedString(?string $value): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        $resolved = trim($value);

        return filled($resolved) ? $resolved : null;
    }
}
