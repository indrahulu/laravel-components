# Link Component

`x-comp::link` is a reusable anchor component with semantic variants, underline controls, icon support, and accessibility handling for icon-only mode.

## Component Tag Registration

The tag `<x-comp::link />` is registered through Blade component namespace in the package service provider.

## Basic Usage

```blade
<x-comp::link :url="route('dashboard')">
    Go to Dashboard
</x-comp::link>
```

## Props Reference

| Prop | Type | Default | Valid Values / Alternatives | Purpose |
| --- | --- | --- | --- | --- |
| `url` | `?string` | `#` | URL string or `null` | Link target (`href`). |
| `newTab` | `bool` | `false` | `true` / `false` | Opens link in new tab with secure `rel`. |
| `target` | `?string` | `null` | target string or `null` | Explicit anchor target override. |
| `rel` | `?string` | `null` | rel string or `null` | Explicit `rel` override. |
| `download` | `mixed` | `false` | `false`, `true`, non-empty string | Enables file download behavior on anchor. |
| `variant` | `string` | `primary` | `primary`, `secondary`, `success`, `warning`, `info`, `danger` (fallback `primary`) | Semantic color set. |
| `tone` | `string` | `soft` | `soft`, `strong` (fallback `soft`) | Intensity of selected variant. |
| `underline` | `string` | `hover` | `hover`, `always`, `never` (fallback `hover`) | Underline behavior mode. |
| `underlineStyle` | `string` | `solid` | `solid`, `dashed`, `dotted` (fallback `solid`) | Underline decoration style. |
| `underlineOffset` | `string` | `sm` | `none`, `sm`, `md`, `lg` (fallback `sm`) | Underline offset spacing. |
| `disabled` | `bool` | `false` | `true` / `false` | Applies non-interactive disabled state. |
| `ariaLabel` | `?string` | `null` | text or `null` | Accessibility label override. |
| `icon` | `?string` | `null` | icon name or `null` | Optional icon rendered by `<x-icon>`. |
| `iconPosition` | `string` | `leading` | `leading`, `trailing` (fallback `leading`) | Icon placement in non-icon-only mode. |
| `iconOnly` | `bool` | `false` | `true` / `false` | Icon-only visual mode (active only if icon exists). |

## Fallback and Resolution Rules

1. `url` falls back to `#` when empty.
2. `variant`, `tone`, `underline`, `underlineStyle`, `underlineOffset`, and `iconPosition` each use safe fallback values when invalid.
3. `iconOnly` becomes active only when `icon` is filled.
4. `target` resolution:
   - explicit `target` prop
   - `_blank` when `newTab=true` and `target` empty
5. `rel` resolution:
   - explicit `rel` prop
   - `noopener noreferrer` when opening new tab and `rel` empty
6. `download` resolution:
   - `true` renders boolean `download` attribute
   - non-empty string renders `download="filename"`
   - all other values disable download attribute
7. If `newTab=true`, component adds (when not overridden):
   - `target="_blank"`
   - `rel="noopener noreferrer"`
8. If `disabled=true`, component adds:
   - `aria-disabled="true"`
   - `tabindex="-1"`
9. Icon-only accessibility resolution:
   - `title`: explicit `title` attribute first, then slot text
   - `aria-label`: explicit attribute, then `ariaLabel`, then slot text, then `Link`

## Attribute Forwarding

- Most attributes are forwarded to `<a>` except reserved keys:
  - `class`, `href`, `target`, `rel`, `title`, `aria-label`
- Common forwarded attributes:
  - `id`
  - `data-*`
  - `wire:*`
  - `x-*`
  - `aria-*`

## Usage Examples

```blade
<x-comp::link url="https://laravel.com/docs/12.x" newTab variant="info" tone="strong">
    Laravel Docs
</x-comp::link>
```

```blade
<x-comp::link url="#" underline="always" underlineStyle="dashed" underlineOffset="md">
    Dashed underline link
</x-comp::link>
```

```blade
<x-comp::link
    url="#"
    icon="lucide-pencil"
    iconOnly
    ariaLabel="Edit data"
>
    Edit data
</x-comp::link>
```

## Styling Customization

Styling priority:

1. `components.link.class.*`
2. per-usage wrapper class via component `class` attribute

Example override:

```php
'components' => [
    'link' => [
        'class' => [
            'variant' => [
                'primary' => [
                    'strong' => 'text-blue-600 hover:text-blue-700',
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

- `<x-icon>` should be available in host app when using `icon` or icon-only mode.


For setup and theming integration details, use `README.md` (Quick Start) and `docs/theming/theme-contract.md`.
