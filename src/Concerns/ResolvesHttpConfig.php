<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Concerns;

trait ResolvesHttpConfig
{
    /**
     * @return array<string,string>
     */
    protected function normalizeScalarMap(mixed $map): array
    {
        if (! is_array($map)) {
            return [];
        }

        return collect($map)
            ->filter(fn (mixed $value, mixed $key): bool => is_scalar($key) && is_scalar($value))
            ->mapWithKeys(fn (mixed $value, mixed $key): array => [(string) $key => (string) $value])
            ->all();
    }

    /**
     * @param  array<int,string>  $allowed
     */
    protected function resolveHttpMethod(mixed $value, string $default = 'GET', array $allowed = ['GET', 'POST']): string
    {
        if (! is_string($value)) {
            return $default;
        }

        $resolved = strtoupper(trim($value));

        return in_array($resolved, $allowed, true) ? $resolved : $default;
    }
}
