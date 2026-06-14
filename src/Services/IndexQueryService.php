<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Services;

use Illuminate\Database\Eloquent\Builder;

class IndexQueryService
{
    public function applyCaseInsensitiveOrder(Builder $query, string $column, string $direction): void
    {
        $resolvedDirection = $this->resolveSortDirection($direction);
        $wrappedColumn = $query->getQuery()->getGrammar()->wrap($column);

        $query->orderByRaw("LOWER(COALESCE({$wrappedColumn}, '')) {$resolvedDirection}");
    }

    public function applyCaseInsensitiveOrderBySubquery(Builder $query, Builder $subquery, string $direction): void
    {
        $resolvedDirection = $this->resolveSortDirection($direction);
        $baseSubquery = $subquery->toBase();
        $subquerySql = $baseSubquery->toSql();
        $subqueryBindings = $baseSubquery->getBindings();

        $query->orderByRaw(
            "LOWER(COALESCE(({$subquerySql}), '')) {$resolvedDirection}",
            $subqueryBindings
        );
    }

    public function applyCaseInsensitiveOrderByExpression(
        Builder $query,
        string $expressionSql,
        array $bindings,
        string $direction,
    ): void {
        $resolvedDirection = $this->resolveSortDirection($direction);

        $query->orderByRaw(
            "LOWER(COALESCE(({$expressionSql}), '')) {$resolvedDirection}",
            $bindings
        );
    }

    public function resolveSortKey(mixed $value, array $sortMap, string $defaultKey): string
    {
        if (is_string($value)) {
            $resolved = trim($value);

            if (filled($resolved)) {
                return array_key_exists($resolved, $sortMap) ? $resolved : $defaultKey;
            }
        }

        return $defaultKey;
    }

    public function resolveSortDirection(mixed $value, string $defaultDirection = 'asc'): string
    {
        return $value === 'desc' ? 'desc' : $defaultDirection;
    }

    public function resolveRowsPerPage(mixed $value): int
    {
        $options = collect(config('laravel-components.utilities.index.rows_per_page.options', [5, 10, 25, 50]))
            ->map(fn (mixed $option): int => (int) $option)
            ->filter(fn (int $option): bool => $option > 0)
            ->unique()
            ->values();

        if ($options->isEmpty()) {
            $options = collect([5, 10, 25, 50]);
        }

        $default = (int) config('laravel-components.utilities.index.rows_per_page.default', 10);

        if (! $options->contains($default)) {
            $default = $options->first();
        }

        $rows = is_numeric($value) ? (int) $value : 0;

        if (! $options->contains($rows)) {
            return $default;
        }

        return $rows;
    }

    public function resolveFilterText(mixed $value): ?string
    {
        if (! is_string($value) && ! is_numeric($value)) {
            return null;
        }

        $resolved = trim((string) $value);

        if (! filled($resolved)) {
            return null;
        }

        return $resolved;
    }

    public function applyStringPresenceStatusFilter(Builder $query, string $column, ?string $status): void
    {
        if (! in_array($status, ['ada', 'tidak'], true)) {
            return;
        }

        if ($status === 'ada') {
            $query
                ->whereNotNull($column)
                ->whereRaw("trim({$column}) <> ''");

            return;
        }

        $query->where(function (Builder $nestedQuery) use ($column): void {
            $nestedQuery
                ->whereNull($column)
                ->orWhereRaw("trim({$column}) = ''");
        });
    }

    public function applyPositiveNumberStatusFilter(Builder $query, string $column, ?string $status): void
    {
        if (! in_array($status, ['ada', 'tidak'], true)) {
            return;
        }

        if ($status === 'ada') {
            $query->where($column, '>', 0);

            return;
        }

        $query->where(function (Builder $nestedQuery) use ($column): void {
            $nestedQuery
                ->whereNull($column)
                ->orWhere($column, '<=', 0);
        });
    }

    public function applyBooleanStatusFilter(
        Builder $query,
        string $column,
        ?string $status,
        string $trueValue = 'ya',
        string $falseValue = 'tidak',
    ): void {
        if (! in_array($status, [$trueValue, $falseValue], true)) {
            return;
        }

        $query->where($column, $status === $trueValue);
    }

    public function applyNullableColumnPresenceStatusFilter(Builder $query, string $column, ?string $status): void
    {
        if (! in_array($status, ['ada', 'tidak'], true)) {
            return;
        }

        if ($status === 'ada') {
            $query->whereNotNull($column);

            return;
        }

        $query->whereNull($column);
    }

    public function applyRelationPresenceStatusFilter(Builder $query, string $relation, ?string $status): void
    {
        if (! in_array($status, ['ada', 'tidak'], true)) {
            return;
        }

        if ($status === 'ada') {
            $query->whereHas($relation);

            return;
        }

        $query->whereDoesntHave($relation);
    }
}
