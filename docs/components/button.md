# Button Component

`x-comp::button` is a reusable action component that supports button mode and link mode with consistent semantic styles.

## Component Tag Registration

The tag `<x-comp::button />` is registered through Blade component namespace in the package service provider.

## Basic Usage

```blade
<x-comp::button variant="primary">
    Save
</x-comp::button>
```

## Props Reference

| Prop | Type | Default | Valid Values / Alternatives | Purpose |
| --- | --- | --- | --- | --- |
| `variant` | `string` | `primary` | `primary`, `secondary`, `success`, `warning`, `info`, `danger`, `ghost` (fallback `primary`) | Defines semantic color style. |
| `tone` | `string` | `strong` | `soft`, `strong` (fallback `strong`) | Defines style intensity for selected variant. |
| `size` | `string` | `md` | `sm`, `md`, `lg` (fallback `md`) | Controls dimensions and spacing. |
| `url` | `?string` | `null` | URL or `null` | Enables link mode (`<a>`) when filled. |
| `newTab` | `bool` | `false` | `true` / `false` | Forces `_blank` target when target is not provided. |
| `download` | `mixed` | `false` | `true`, filename string, or `false` | Adds download attribute in link mode. |
| `target` | `?string` | `null` | target value or `null` | Link target override. |
| `rel` | `?string` | `null` | rel value or `null` | Link rel override. |
| `type` | `string` | `button` | `button`, `submit`, `reset` (fallback `button`) | Native button type (button mode). |
| `disabled` | `bool` | `false` | `true` / `false` | Disables interaction. |
| `loading` | `bool` | `false` | `true` / `false` | Shows loading icon and forces disabled behavior. |
| `fullWidth` | `bool` | `false` | `true` / `false` | Applies full-width layout. |
| `ariaLabel` | `?string` | `null` | text or `null` | Accessibility label override. |
| `icon` | `?string` | `null` | icon name or `null` | Renders leading/trailing icon. |
| `iconPosition` | `string` | `leading` | `leading`, `trailing` (fallback `leading`) | Icon placement when not loading. |
| `iconOnly` | `bool` | `false` | `true` / `false` | Icon-only visual mode (active only if icon exists). |

## Fallback and Resolution Rules

1. `variant` falls back to `primary` if value is invalid.
2. `tone` falls back to `strong` if value is invalid.
3. `size` falls back to `md` if value is invalid.
4. `type` falls back to `button` if value is invalid.
5. `iconOnly` is active only when `icon` is non-empty.
6. Final disabled state is `disabled || loading`.
7. In link mode with `newTab=true`, default `target` becomes `_blank` and default `rel` becomes `noopener noreferrer`.

## Attribute Forwarding

- Most attributes are forwarded to rendered element (`<button>` or `<a>`) except reserved keys:
  - `class`, `title`, `aria-label`, `type`, `href`, `target`, `rel`, `download`
- Common forwarded attributes:
  - `id`
  - `name`
  - `data-*`
  - `wire:*`
  - `x-*`
  - `form`

## Usage Examples

```blade
<x-comp::button variant="success" icon="lucide-check">
    Publish
</x-comp::button>
```

```blade
<x-comp::button
    url="/reports/export"
    :download="true"
    variant="secondary"
    icon="lucide-download"
>
    Export
</x-comp::button>
```

```blade
<x-comp::button
    icon="lucide-trash-2"
    iconOnly
    ariaLabel="Delete record"
    variant="danger"
>
    Delete record
</x-comp::button>
```

## Styling Customization

Styling priority:

1. `components.button.class.*`
2. per-usage wrapper class via component `class` attribute

Example override:

```php
'components' => [
    'button' => [
        'class' => [
            'variant' => [
                'primary' => [
                    'strong' => 'border-transparent bg-blue-600 text-white hover:bg-blue-700',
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
php artisan vendor:publish --tag=laravel-components-theme
php artisan vendor:publish --tag=laravel-components-safelist
php artisan vendor:publish --tag=laravel-components-docs
```

## Prerequisites

- `<x-icon>` must be available in host app when using `icon` or loading state (for example via `blade-ui-kit/blade-icons` plus your icon set).

For setup and theming integration details, use `README.md` (Quick Start) and `docs/theming/theme-contract.md`.
