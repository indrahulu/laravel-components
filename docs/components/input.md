# Input Component

`x-comp::input` adalah komponen input reusable untuk Laravel/Livewire.

## Component Tag Registration

Tag `<x-comp::input />` diregistrasikan melalui Blade component namespace di service provider package. Ini membuat pola tag tetap konsisten untuk komponen lain di package (`<x-comp::... />`).

## Basic Usage

```blade
<x-comp::input
    name="nama_lengkap"
    label="Nama Lengkap"
    placeholder="Masukkan nama lengkap"
    hint="Gunakan nama sesuai data anggota."
/>
```

## Props Reference

| Prop | Type | Default | Nilai valid / alternatif | Kegunaan |
| --- | --- | --- | --- | --- |
| `name` | `string` | required | nama field form apa pun, contoh `email`, `user.name` | Nama field input dan key untuk `old()`/error bag. |
| `label` | `?string` | `null` | teks label atau `null` | Menampilkan label visual di atas input. |
| `type` | `string` | `text` | seluruh type HTML input valid, contoh `text`, `email`, `password`, `number`, `date`, `time`, `url`, `search`, `tel` | Menentukan tipe input HTML. |
| `value` | `mixed` | `null` | string/number/bool/null | Nilai explicit input. Jika `null`, komponen fallback ke `old(name)`. |
| `placeholder` | `?string` | `null` | string atau `null` | Placeholder input. |
| `hint` | `?string` | `null` | string atau `null` | Teks bantuan di bawah input. |
| `required` | `bool` | `false` | `true` / `false` | Menambahkan atribut `required` dan tanda `*` pada label. |
| `disabled` | `bool` | `false` | `true` / `false` | Menonaktifkan input (`disabled`). |
| `readonly` | `bool` | `false` | `true` / `false` | Membuat input hanya-baca (`readonly`). |
| `id` | `string\|int\|null` | `null` | ID custom atau `null` | ID elemen input. Jika `null`, ID di-generate otomatis. |
| `ariaLabel` | `?string` | `null` | string atau `null` | Label aksesibilitas untuk screen reader saat `label` visual tidak dipakai. |
| `suppressErrorWhenLoading` | `bool` | `false` | `true` / `false` | Menyembunyikan teks error saat loading (biasanya untuk Livewire request). |
| `loadingTarget` | `?string` | `null` | string target wire atau `null` | Override target loading untuk perilaku `wire:loading`. |
| `size` | `string` | `md` | `sm`, `md`, `lg` (nilai lain otomatis fallback ke `md`) | Menentukan ukuran tinggi/padding/font input. |
| `inputClass` | `?string` | `null` | string class tambahan atau `null` | Menambah class khusus pada elemen `<input>`. |

## Fallback and Resolution Rules

1. Nilai input: `value` diprioritaskan, jika `value` `null` maka gunakan `old(name)`.
2. ID input: jika `id` tidak diisi, komponen membuat ID otomatis berbasis `name` + ULID.
3. `aria-label`: dipakai jika `label` kosong. Urutannya `ariaLabel` lalu fallback dari `name`.
4. Ukuran: hanya `sm`, `md`, `lg` yang valid. Nilai di luar itu otomatis menjadi `md`.

## Attribute Forwarding

- `class` pada komponen diterapkan ke wrapper komponen.
- `inputClass` diterapkan ke elemen `<input>`.
- Attribute selain `class` dan `wire:target` diteruskan ke `<input>`, contoh:
  - `wire:model`
  - `wire:loading.attr`
  - `autocomplete`
  - `min`, `max`, `step`, `maxlength`
- Jika `loadingTarget` tidak diisi, komponen memakai `wire:target` dari attributes jika ada.

## Usage Examples

```blade
<x-comp::input
    name="email"
    type="email"
    label="Email"
    placeholder="nama@email.com"
    required
/>
```

```blade
<x-comp::input
    name="catatan_internal"
    ariaLabel="Catatan Internal"
    placeholder="Input tanpa label visual"
/>
```

```blade
<x-comp::input
    name="jumlah"
    type="number"
    size="sm"
    inputClass="text-right"
    min="0"
    step="1"
/>
```

```blade
<x-comp::input
    wire:model="name"
    name="name"
    label="Nama"
    suppressErrorWhenLoading
    loadingTarget="save"
/>
```

## Styling Customization

Runtime styling untuk input dibentuk dengan urutan prioritas:

1. `tokens` global (`radius`, `ring`, `transition`)
2. override khusus komponen di `components.input.class.*`
3. prop `inputClass` pada pemakaian komponen

Contoh override token global:

```php
'tokens' => [
    'radius' => 'rounded-lg',
    'ring' => 'focus-visible:ring-2 focus-visible:ring-blue-500',
    'transition' => 'transition duration-150',
],
```

Contoh override class komponen melalui `config/laravel-components.php`:

```php
'components' => [
    'input' => [
        'class' => [
            'wrapper' => 'space-y-2',
            'label' => 'block text-sm font-medium text-gray-800',
            'input' => [
                'base' => 'block w-full rounded-lg border bg-white text-gray-900',
                'size' => [
                    'sm' => 'h-8 px-3 text-xs',
                    'md' => 'h-10 px-4 text-sm',
                    'lg' => 'h-12 px-4 text-base',
                ],
                'state' => [
                    'default' => 'border-gray-300',
                    'error' => 'border-red-500',
                    'disabled' => 'disabled:opacity-60',
                ],
            ],
        ],
    ],
],
```

`prefix` di config adalah metadata package dan tidak dipakai sebagai sumber runtime registrasi komponen.

## Publish Assets

```bash
php artisan vendor:publish --tag=laravel-components-config
php artisan vendor:publish --tag=laravel-components-views
php artisan vendor:publish --tag=laravel-components-theme
php artisan vendor:publish --tag=laravel-components-safelist
php artisan vendor:publish --tag=laravel-components-docs
```

For setup and theming integration details, use `README.md` (Quick Start) and `docs/theming/theme-contract.md`.

