# Select Component

`x-comp::select` is a reusable select component for Laravel and Livewire forms.

## Component Tag Registration

The tag `<x-comp::select />` is registered through Blade component namespace in the package service provider.

## Basic Usage

```blade
<x-comp::select
    name="status"
    label="Status"
    :options="['active' => 'Active', 'inactive' => 'Inactive']"
    placeholder="Choose status"
/>
```

## Props Reference

| Prop | Type | Default | Valid Values / Alternatives | Purpose |
| --- | --- | --- | --- | --- |
| `name` | `string` | required | any form field key | Select field name and key for `old()`/error bag lookup. |
| `label` | `?string` | `null` | text or `null` | Visual label above select. |
| `options` | `array` | `[]` | associative array or array of `['value' => ..., 'label' => ...]` | Select options source. |
| `value` | `mixed` | `null` | scalar/null | Explicit selected value. Falls back to `old(name)` when null. |
| `placeholder` | `?string` | `null` | text or `null` | Placeholder option text (empty value). |
| `hint` | `?string` | `null` | text or `null` | Helper text below select. |
| `required` | `bool` | `false` | `true` / `false` | Adds required attribute and required mark on label. |
| `disabled` | `bool` | `false` | `true` / `false` | Disables select control. |
| `labelHidden` | `bool` | `false` | `true` / `false` | Hides visual label while preserving field functionality. |
| `id` | `string\|int\|null` | `null` | custom id or `null` | Control id. Auto-generated when null. |
| `ariaLabel` | `?string` | `null` | text or `null` | Accessibility label when visual label is not present. |
| `suppressErrorWhenLoading` | `bool` | `false` | `true` / `false` | Hides error text while loading state is active. |
| `spinnerLoadingTarget` | `?string` | `null` | Livewire target string or `null` | Shows spinner using `wire:loading` for specific target. |
| `emitEvent` | `?string` | `null` | event name or `null` | Browser event emitted when selection changes. |
| `listenEvent` | `?string` | `null` | event name or `null` | Browser event listened to for cascading options. |
| `ajaxUrl` | `?string` | `null` | URL or `null` | Endpoint for cascading option fetch. |
| `ajaxParam` | `string` | `parent_value` | any query/body param key | Parent value parameter key for cascade request. |
| `ajaxMethod` | `string` | `GET` | `GET`, `POST` (fallback `GET`) | HTTP method for cascade request. |
| `ajaxDataKey` | `string` | `data` | JSON key string | Response key that contains option array payload. |
| `size` | `string` | `md` | `sm`, `md`, `lg` (fallback `md`) | Control size variant. |
| `selectClass` | `?string` | `null` | class string or `null` | Additional classes for `<select>`. |
| `iconClass` | `?string` | `null` | class string or `null` | Additional classes for dropdown icon component. |

## Fallback and Resolution Rules

1. Selected value: `value` is prioritized; fallback to `old(name)` when `value` is null.
2. ID: custom `id` is used when provided; otherwise generated from `name` + ULID.
3. `aria-label`: used when `label` is empty; priority `ariaLabel` then fallback from `name`.
4. `size`: only `sm`, `md`, `lg` are valid; invalid values fallback to `md`.
5. `ajaxMethod`: only `GET` and `POST` are valid; invalid values fallback to `GET`.

## Attribute Forwarding

- Wrapper receives component `class` through `$attributes->get('class')`.
- Most attributes are forwarded to `<select>` except reserved keys:
  - `class`
  - `wire:target` (used separately for loading behavior)
- Common forwarded attributes:
  - `wire:model`
  - `wire:loading.attr`
  - `data-*`
  - `autofocus`

## Usage Examples

```blade
<x-comp::select
    name="year"
    label="Year"
    :options="['2025' => '2025', '2026' => '2026']"
    :value="request('year')"
/>
```

```blade
<x-comp::select
    name="quick_filter"
    ariaLabel="Quick Filter"
    :options="['new' => 'New', 'old' => 'Old']"
    labelHidden
/>
```

```blade
<x-comp::select
    name="district_id"
    label="District"
    listenEvent="parent-changed"
    emitEvent="district-changed"
    ajaxUrl="/api/districts"
    ajaxParam="region_id"
    spinnerLoadingTarget="save"
/>
```

## Styling Customization

Styling priority:

1. global tokens (`radius`, `ring`, `transition`)
2. `components.select.class.*`
3. per-usage overrides (`selectClass`, `iconClass`)

Example override:

```php
'components' => [
    'select' => [
        'class' => [
            'control' => [
                'base' => 'block w-full rounded-lg border bg-white text-gray-900',
                'state' => [
                    'default' => 'border-gray-300',
                    'error' => 'border-red-500',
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
- AlpineJS must be loaded for interactive and cascade behavior.
- `<x-icon>` must be available (for example via `blade-ui-kit/blade-icons` plus your icon set).

For setup and theming integration details, use `README.md` (Quick Start) and `docs/theming/theme-contract.md`.
