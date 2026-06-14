# Select Remote Component

`x-comp::select-remote` is a reusable remote-search select component for Laravel and Livewire forms.

## Component Tag Registration

The tag `<x-comp::select-remote />` is registered through Blade component namespace in the package service provider.

## Basic Usage

```blade
<x-comp::select-remote
    name="unit_id"
    label="Unit"
    :remote-url="route('api.unit.options')"
    :value="request('unit_id')"
    placeholder="Pilih unit"
    search-placeholder="Ketik nama unit..."
/>
```

## Props Reference

| Prop | Type | Default | Valid Values / Alternatives | Purpose |
| --- | --- | --- | --- | --- |
| `name` | `string` | required | any form field key | Hidden input field name and key for `old()`/error bag lookup. |
| `label` | `?string` | `null` | text or `null` | Visual label above trigger button. |
| `value` | `mixed` | `null` | scalar/null | Explicit selected value; falls back to `old(name)` when null. |
| `selectedOption` | `mixed` | `null` | `['value' => ..., 'label' => ...]` or `null` | Initial selected option payload before remote hydration. |
| `placeholder` | `?string` | `Pilih opsi` | text or `null` | Trigger placeholder when no selected option. |
| `hint` | `?string` | `null` | text or `null` | Helper text below component. |
| `required` | `bool` | `false` | `true` / `false` | Adds required attribute and required mark on label. |
| `disabled` | `bool` | `false` | `true` / `false` | Disables remote select interaction. |
| `labelHidden` | `bool` | `false` | `true` / `false` | Hides visual label while preserving field behavior. |
| `id` | `string\|int\|null` | `null` | custom id or `null` | Control id. Auto-generated when null. |
| `ariaLabel` | `?string` | `null` | text or `null` | Accessibility label when visual label is not present. |
| `searchPlaceholder` | `?string` | `null` | text or `null` | Placeholder text for search input in panel. |
| `emptySearchText` | `?string` | `null` | text or `null` | No-results helper text. |
| `helperMinCharsText` | `?string` | `null` | text or `null` | Helper text shown when search term is under `minChars`. |
| `helperNoParent` | `?string` | `null` | text or `null` | Helper text for dependent mode when parent is empty. |
| `loadingText` | `string` | `Memuat...` | text | Loading state message in options panel. |
| `errorText` | `string` | `Gagal memuat data` | text | Error state message in options panel. |
| `retryText` | `string` | `Coba lagi` | text | Retry button text when fetch fails. |
| `remoteUrl` | `string` | `''` | URL string | Remote endpoint for options request. |
| `searchParam` | `string` | `filter[search]` | any param name | Query/body key used for search keyword. |
| `httpMethod` | `string` | `GET` | `GET`, `POST` (fallback `GET`) | HTTP method for options request. |
| `minChars` | `int` | `3` | integer >= 1 | Minimum search term length before fetch. |
| `debounceMs` | `int` | `300` | integer >= 100 | Debounce delay for search request. |
| `maxResults` | `int` | `20` | integer >= 1 | Max number of results sent as `page[limit]`. |
| `optionValuePath` | `string` | `id` | dot path | Dot path for option value in API item. |
| `optionLabelPath` | `string` | `attributes.label` | dot path | Dot path for option label in API item. |
| `responseDataPath` | `string` | `data` | dot path | Dot path containing array of options in API response. |
| `requestParams` | `array` | `[]` | scalar key/value pairs | Static params merged into each request. |
| `cacheStrategy` | `string` | `memory` | `memory`, `none` (fallback `memory`) | Local fetch cache behavior. |
| `noResultsForTermText` | `?string` | `null` | text or `null` | Overrides no-results message for search term. |
| `emitEvent` | `?string` | `null` | event name or `null` | Browser event emitted when selection changes. |
| `listenEvent` | `?string` | `null` | event name or `null` | Browser event listened to for dependent mode. |
| `parentQueryParam` | `?string` | `null` | param name or `null` | Request key for parent value in dependent mode. |
| `parentInitialValue` | `string\|int\|null` | `null` | scalar/null | Initial parent value in dependent mode. |
| `clearable` | `bool` | `true` | `true` / `false` | Enables clear selected value button. |
| `clearSearchOnClear` | `bool` | `true` | `true` / `false` | Clears search state when selection is cleared. |
| `maxVisibleOptions` | `int` | `5` | integer >= 1 | Visual max option rows before list scroll. |
| `size` | `string` | `md` | `sm`, `md`, `lg` (fallback `md`) | Trigger control size variant. |

## Fallback and Resolution Rules

1. Selected value: `value` is prioritized; fallback to `old(name)` when `value` is null.
2. ID: custom `id` is used when provided; otherwise generated from `name` + ULID.
3. `aria-label`: used when `label` is empty; priority `ariaLabel` then fallback from `name`.
4. `httpMethod`: only `GET` and `POST` are valid; invalid values fallback to `GET`.
5. Numeric props normalize to minimum safe value: `minChars>=1`, `debounceMs>=100`, `maxResults>=1`, `maxVisibleOptions>=1`.
6. `cacheStrategy`: only `memory` and `none` are valid; invalid values fallback to `memory`.

## Attribute Forwarding

- Wrapper receives component `class` through `$attributes->get('class')`.
- Most attributes are forwarded to hidden input except reserved keys:
  - `class`
  - `wire:key`
  - `id`
  - `aria-label`
  - `name`
- Common forwarded attributes:
  - `wire:model`
  - `wire:loading.attr`
  - `data-*`
  - `autofocus`

## Usage Examples

```blade
<x-comp::select-remote
    name="petugas_id"
    label="Petugas/Guru Anggota"
    :remote-url="route('api.petugas.options')"
    :request-params="['filter[active]' => '1']"
    :max-results="15"
/>
```

```blade
<x-comp::select-remote
    name="kecamatan_id"
    label="Kecamatan"
    :remote-url="route('api.kecamatan.options')"
    listenEvent="lokasi:kabupaten:change"
    parentQueryParam="filter[kabupaten_id]"
    :parent-initial-value="$kabupatenId"
/>
```

```blade
<x-comp::select-remote
    name="unit_id"
    :remote-url="route('api.unit.options')"
    :value="$unitId"
    :selected-option="['value' => (string) $unitId, 'label' => $unitName]"
    clearable
/>
```

## Styling Customization

Styling priority:

1. global tokens (`radius`, `ring`, `transition`)
2. `components.select_remote.class.*`
3. per-usage wrapper class via component `class` attribute

Example override:

```php
'components' => [
    'select_remote' => [
        'class' => [
            'control' => [
                'trigger' => [
                    'state' => [
                        'default' => 'border-gray-300',
                        'error' => 'border-red-500',
                    ],
                ],
            ],
        ],
    ],
],
```

## Publish Assets

```bash
php artisan vendor:publish --tag=laravel-components-config
php artisan vendor:publish --tag=laravel-components-views
php artisan vendor:publish --tag=laravel-components-assets
php artisan vendor:publish --tag=laravel-components-theme
php artisan vendor:publish --tag=laravel-components-safelist
php artisan vendor:publish --tag=laravel-components-docs
```

## Prerequisites

- Publish package assets at least once: `php artisan vendor:publish --tag=laravel-components-assets`.
- AlpineJS must be loaded for interactive behavior.
- Axios must be available globally as `window.axios`.
- `<x-icon>` must be available (for example via `blade-ui-kit/blade-icons` plus your icon set).

For setup and theming integration details, use `README.md` (Quick Start) and `docs/theming/theme-contract.md`.


