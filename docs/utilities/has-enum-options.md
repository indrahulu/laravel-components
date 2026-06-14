# Has Enum Options

## Purpose

`HasEnumOptions` menyediakan helper standar untuk mengubah enum cases menjadi daftar nilai dan opsi select.

## Basic Usage

```php
use Indrahulu\LaravelComponents\Concerns\HasEnumOptions;

enum UserRole: string
{
    use HasEnumOptions;

    case Admin = 'admin';
    case Member = 'member';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Admin',
            self::Member => 'Member',
        };
    }
}
```

## API Contract

| Method | Signature | Return |
| --- | --- | --- |
| `values` | `values()` | `list<int|string>` |
| `options` | `options()` | `list<array{value:int|string,label:string}>` |

## Behavior and Resolution Rules

- `values()` mengambil seluruh `value` dari enum case.
- `options()` menghasilkan array berbentuk:
  - `['value' => <enum value>, 'label' => <hasil method label()>]`

## Usage Scenarios

- Menyediakan options untuk dropdown/filter.
- Menstandarkan transform enum ke data UI.

## Prerequisites and Constraints

- Enum yang memakai trait ini harus punya method `label(): string`.
- Trait didesain untuk enum backed value (`int|string`).

## Testing Notes

- Uji `values()` mengembalikan urutan sesuai enum case declaration.
- Uji `options()` mengembalikan `value` dan `label` yang tepat.
