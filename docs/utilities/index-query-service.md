# Index Query Service

## Purpose

`IndexQueryService` menyediakan helper umum untuk sorting, filtering, dan normalisasi input query pada halaman index.

## Basic Usage

```php
use Indrahulu\LaravelComponents\Services\IndexQueryService;

public function index(Request $request, IndexQueryService $indexQueryService): View
{
    $rowsPerPage = $indexQueryService->resolveRowsPerPage($request->query('rows'));

    $query = User::query();
    $indexQueryService->applyCaseInsensitiveOrder($query, 'name', 'asc');

    $users = $query->paginate($rowsPerPage);

    return view('users.index', compact('users'));
}
```

## API Contract

| Method | Signature | Return |
| --- | --- | --- |
| `applyCaseInsensitiveOrder` | `applyCaseInsensitiveOrder(Builder $query, string $column, string $direction)` | `void` |
| `applyCaseInsensitiveOrderBySubquery` | `applyCaseInsensitiveOrderBySubquery(Builder $query, Builder $subquery, string $direction)` | `void` |
| `applyCaseInsensitiveOrderByExpression` | `applyCaseInsensitiveOrderByExpression(Builder $query, string $expressionSql, array $bindings, string $direction)` | `void` |
| `resolveSortKey` | `resolveSortKey(mixed $value, array $sortMap, string $defaultKey)` | `string` |
| `resolveSortDirection` | `resolveSortDirection(mixed $value, string $defaultDirection = 'asc')` | `string` |
| `resolveRowsPerPage` | `resolveRowsPerPage(mixed $value)` | `int` |
| `resolveFilterText` | `resolveFilterText(mixed $value)` | `?string` |
| `applyStringPresenceStatusFilter` | `applyStringPresenceStatusFilter(Builder $query, string $column, ?string $status)` | `void` |
| `applyPositiveNumberStatusFilter` | `applyPositiveNumberStatusFilter(Builder $query, string $column, ?string $status)` | `void` |
| `applyBooleanStatusFilter` | `applyBooleanStatusFilter(Builder $query, string $column, ?string $status, string $trueValue = 'ya', string $falseValue = 'tidak')` | `void` |
| `applyNullableColumnPresenceStatusFilter` | `applyNullableColumnPresenceStatusFilter(Builder $query, string $column, ?string $status)` | `void` |
| `applyRelationPresenceStatusFilter` | `applyRelationPresenceStatusFilter(Builder $query, string $relation, ?string $status)` | `void` |

## Behavior and Resolution Rules

- `resolveRowsPerPage()` membaca konfigurasi:
  - `laravel-components.utilities.index.rows_per_page.options`
  - `laravel-components.utilities.index.rows_per_page.default`
- Jika options tidak valid/kosong, fallback internal: `[5, 10, 25, 50]`.
- Jika default tidak ada di options, default dipaksa ke item pertama options valid.
- Status literal bawaan:
  - presence: `ada` / `tidak`
  - boolean: `ya` / `tidak` (bisa di-override via parameter method).

## Usage Scenarios

- Sorting teks case-insensitive untuk kolom biasa/subquery.
- Filter “memiliki data atau tidak”.
- Normalisasi query param (`sort`, `direction`, `rows`, `search`) sebelum dipakai query builder.

## Prerequisites and Constraints

- Bergantung pada Eloquent query builder (`Illuminate\Database\Eloquent\Builder`).
- Untuk expression/subquery order, pastikan SQL dan bindings valid di database yang dipakai.

## Testing Notes

- Uji konfigurasi rows per page:
  - options valid + default valid.
  - options invalid untuk memastikan fallback internal berjalan.
- Uji minimal satu method sorting dan satu method status filter.
