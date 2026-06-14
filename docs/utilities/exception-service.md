# Exception Service

## Purpose

`ExceptionService` membantu menghasilkan pesan error yang aman untuk ditampilkan ke user, sambil tetap logging detail teknis.

## Basic Usage

```php
use Indrahulu\LaravelComponents\Services\ExceptionService;

public function store(ExceptionService $exceptionService): RedirectResponse
{
    try {
        // ...
    } catch (Throwable $exception) {
        return back()->with('error', $exceptionService->getMessage($exception));
    }
}
```

## API Contract

| Method | Signature | Return |
| --- | --- | --- |
| `getMessage` | `getMessage(Throwable $exception)` | `string` |

## Behavior and Resolution Rules

- Jika exception adalah `QueryException`:
  - default message dari `errorInfo[2]` (atau fallback `getMessage()`).
  - di production: message menjadi `Database error.` dan detail dicatat via `logger()->warning(...)`.
  - jika SQLSTATE `23000`: message menjadi `Data sudah digunakan.`.
- Jika bukan `QueryException`:
  - selalu tulis warning log.
  - di production: message `Error di Aplikasi.`.
  - di non-production: message asli exception.

## Usage Scenarios

- Menangani error saat proses create/update/delete.
- Menstandarkan pesan error user-facing lintas controller.

## Prerequisites and Constraints

- Mengandalkan environment aplikasi Laravel untuk deteksi production (`app()->isProduction()`).
- Mengandalkan logger Laravel (`logger()`).

## Testing Notes

- Uji minimal:
  - `QueryException` dengan SQLSTATE `23000`.
  - `QueryException` non-`23000` di production.
  - exception umum di non-production.
