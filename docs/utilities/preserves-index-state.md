# Preserves Index State

## Purpose

`PreservesIndexState` membantu mempertahankan query state halaman index (search, filter, sorting, pagination) saat redirect kembali ke index.

## Basic Usage

```php
use Indrahulu\LaravelComponents\Concerns\PreservesIndexState;

class UserController extends Controller
{
    use PreservesIndexState;

    public function edit(User $user): View
    {
        $this->captureIndexQueryState();

        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        // ...
        return $this->redirectToIndexWithState('users.index');
    }
}
```

## API Contract

| Method | Signature | Return |
| --- | --- | --- |
| `captureIndexQueryState` | `captureIndexQueryState()` | `void` |
| `redirectToIndexWithState` | `redirectToIndexWithState(string $routeName)` | `mixed` |
| `resolveIndexQueryStateForRedirect` | `resolveIndexQueryStateForRedirect()` | `array` |
| `extractPreviousUrlQueryState` | `extractPreviousUrlQueryState()` | `array` |
| `sanitizeIndexQueryState` | `sanitizeIndexQueryState(array $query)` | `array` |
| `normalizeIndexQueryValue` | `normalizeIndexQueryValue(mixed $value)` | `mixed` |

## Behavior and Resolution Rules

- Prioritas state untuk redirect:
  1. state yang sudah dicapture (`$indexQueryState`)
  2. query dari previous URL
  3. query request saat ini
- Sanitasi nilai:
  - nilai scalar di-cast ke string
  - nilai non-scalar dibuang
  - array kosong hasil normalisasi akan dibuang

## Usage Scenarios

- Setelah `store/update/destroy`, redirect kembali ke index dengan filter/sort/page sebelumnya.
- Menjaga UX list-management agar user tidak “reset ke halaman awal”.

## Prerequisites and Constraints

- Menggunakan helper request/url/redirect Laravel.
- Route index target harus ada dan menerima query string.

## Testing Notes

- Uji sanitasi nested array + non-scalar.
- Uji prioritas resolve state (captured > previous URL > current query).
- Uji URL redirect mengandung query state yang diharapkan.
