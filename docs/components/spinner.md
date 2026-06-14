# Spinner Component

`x-comp::spinner` is a reusable loading indicator component.

## Component Tag Registration

The tag `<x-comp::spinner />` is registered through Blade component namespace in the package service provider.

## Basic Usage

```blade
<x-comp::spinner label="Loading..." />
```

## Props Reference

| Prop | Type | Default | Valid Values / Alternatives | Purpose |
| --- | --- | --- | --- | --- |
| `size` | `string` | `md` | `sm`, `md`, `lg` (invalid values fallback to `md`) | Controls spinner dimensions and border thickness. |
| `variant` | `string` | `primary` | `primary`, `secondary`, `success`, `warning`, `info`, `danger`, `muted`, `inverse` | Controls spinner and label color variant. |
| `label` | `?string` | `null` | text or `null` | Optional visible loading label. |
| `inline` | `bool` | `false` | `true` / `false` | Uses inline container layout when `true`. |
| `spinnerClass` | `?string` | `null` | class string or `null` | Additional classes for spinner element. |
| `labelClass` | `?string` | `null` | class string or `null` | Additional classes for visible label text. |

## Fallback and Resolution Rules

1. `size` falls back to `md` if value is invalid.
2. `variant` falls back to `primary` if value is invalid.
3. If `label` is empty, component renders screen-reader text `"Loading..."`.

## Attribute Forwarding

- Wrapper receives `$attributes`.
- You can pass additional wrapper attributes such as `class`, `id`, or `data-*`.

## Usage Examples

```blade
<x-comp::spinner size="sm" variant="muted" :inline="true" />
```

```blade
<x-comp::spinner size="lg" variant="success" label="Syncing data..." />
```

## Styling Customization

Styling priority:

1. `tokens` (global primitives when used by component runtime)
2. `components.spinner.class.*`
3. per-usage overrides (`spinnerClass`, `labelClass`)

Example override:

```php
'components' => [
    'spinner' => [
        'class' => [
            'spinner' => [
                'variant' => [
                    'primary' => 'text-blue-600',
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

For setup and theming integration details, use `README.md` (Quick Start) and `docs/theming/theme-contract.md`.
