# Badge Component

`x-comp::badge` is a reusable status label component for compact semantic indicators.

## Component Tag Registration

The tag `<x-comp::badge />` is registered through Blade component namespace in the package service provider.

## Basic Usage

```blade
<x-comp::badge variant="success" dot>
    Active
</x-comp::badge>
```

## Props Reference

| Prop | Type | Default | Valid Values / Alternatives | Purpose |
| --- | --- | --- | --- | --- |
| `variant` | `string` | `primary` | `primary`, `secondary`, `success`, `warning`, `info`, `danger` (fallback `primary`) | Defines badge semantic color scheme. |
| `tone` | `string` | `soft` | `soft`, `strong` (fallback `soft`) | Defines visual intensity for the selected variant. |
| `size` | `string` | `md` | `sm`, `md` (fallback `md`) | Controls badge dimensions and text size. |
| `icon` | `?string` | `null` | icon name or `null` | Renders an optional leading icon via `<x-icon>`. |
| `dot` | `bool` | `false` | `true` / `false` | Renders an optional leading status dot. |

## Fallback and Resolution Rules

1. `variant` falls back to `primary` if value is invalid.
2. `tone` falls back to `soft` if value is invalid.
3. `size` falls back to `md` if value is invalid.
4. `icon` is rendered only when non-empty string.

## Attribute Forwarding

- Wrapper receives `$attributes`.
- You can pass additional wrapper attributes such as `class`, `id`, `data-*`, or `aria-*`.

## Usage Examples

```blade
<x-comp::badge variant="secondary">Secondary</x-comp::badge>
<x-comp::badge variant="warning" tone="strong">Warning</x-comp::badge>
```

```blade
<x-comp::badge size="sm" dot>Small Dot</x-comp::badge>
<x-comp::badge icon="lucide-info" variant="info">Info</x-comp::badge>
```

## Styling Customization

Styling priority:

1. `components.badge.class.*`
2. per-usage wrapper class via component `class` attribute

Example override:

```php
'components' => [
    'badge' => [
        'class' => [
            'variant' => [
                'success' => [
                    'soft' => 'border-green-300 bg-green-100 text-green-700',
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

- `<x-icon>` must be available in host app when using the `icon` prop (for example via `blade-ui-kit/blade-icons` plus your icon set).

For setup and theming integration details, use `README.md` (Quick Start) and `docs/theming/theme-contract.md`.
