<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Concerns;

use Illuminate\Support\Collection;

trait PreservesIndexState
{
    protected array $indexQueryState = [];

    protected function captureIndexQueryState(): void
    {
        $this->indexQueryState = $this->sanitizeIndexQueryState(request()->query());
    }

    protected function redirectToIndexWithState(string $routeName): mixed
    {
        return redirect()->route($routeName, $this->resolveIndexQueryStateForRedirect());
    }

    protected function resolveIndexQueryStateForRedirect(): array
    {
        if ($this->indexQueryState !== []) {
            return $this->indexQueryState;
        }

        $previousQuery = $this->extractPreviousUrlQueryState();

        if ($previousQuery !== []) {
            return $previousQuery;
        }

        return $this->sanitizeIndexQueryState(request()->query());
    }

    protected function extractPreviousUrlQueryState(): array
    {
        $previousUrl = url()->previous();

        if (! is_string($previousUrl) || $previousUrl === '') {
            return [];
        }

        $previousQuery = parse_url($previousUrl, PHP_URL_QUERY);

        if (! is_string($previousQuery) || $previousQuery === '') {
            return [];
        }

        parse_str($previousQuery, $parsedQuery);

        if (! is_array($parsedQuery)) {
            return [];
        }

        return $this->sanitizeIndexQueryState($parsedQuery);
    }

    protected function sanitizeIndexQueryState(array $query): array
    {
        return collect($query)
            ->map(fn (mixed $value): mixed => $this->normalizeIndexQueryValue($value))
            ->reject(fn (mixed $value): bool => $value === null)
            ->all();
    }

    protected function normalizeIndexQueryValue(mixed $value): mixed
    {
        if (is_array($value)) {
            /** @var Collection<int|string, mixed> $normalized */
            $normalized = collect($value)
                ->map(fn (mixed $child): mixed => $this->normalizeIndexQueryValue($child))
                ->reject(fn (mixed $child): bool => $child === null);

            return $normalized->isEmpty() ? null : $normalized->all();
        }

        if (! is_scalar($value)) {
            return null;
        }

        return (string) $value;
    }
}
