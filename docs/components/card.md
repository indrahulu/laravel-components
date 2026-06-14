# Card Component

`x-comp::card` is a reusable surface wrapper for grouped content with optional header/actions/footer sections and semantic status variants.

## Component Tag Registration

The tag `<x-comp::card />` is registered through Blade component namespace in the package service provider.

## Basic Usage

```blade
<x-comp::card title="Summary" subtitle="This month">
    <p>Total records: 1,248</p>
</x-comp::card>
```

## Props Reference

| Prop | Type | Default | Valid Values / Alternatives | Purpose |
| --- | --- | --- | --- | --- |
| `title` | `?string` | `null` | text or `null` | Header title. |
| `subtitle` | `?string` | `null` | text or `null` | Header subtitle. |
| `variant` | `string` | `default` | `default`, `muted`, `outlined`, `success`, `warning`, `info`, `danger` (fallback `default`) | Selects visual surface scheme. |
| `tone` | `string` | `soft` | `soft`, `strong` (fallback `soft`) | Controls intensity for status variants. |
| `as` | `string` | `article` | `article`, `section`, `div`, `aside` (fallback `article`) | Sets wrapper HTML tag. |

## Fallback and Resolution Rules

1. `variant` falls back to `default` for invalid values.
2. `tone` falls back to `soft` for invalid values.
3. `as` falls back to `article` for unsupported tags.
4. Header renders when at least one exists: `title`, `subtitle`, or `actions` slot.
5. Body padding switches automatically between `with_header` and `without_header` classes.
6. `tone` only changes status variants (`success`, `warning`, `info`, `danger`); neutral variants keep stable styles.

## Attribute Forwarding

- Attributes are forwarded to the wrapper element.
- Common forwarded attributes:
  - `id`
  - `data-*`
  - `wire:*`
  - `x-*`
  - `aria-*`

## Usage Examples

```blade
<x-comp::card variant="success" tone="strong" title="Payment">
    <x-slot:actions>
        <x-comp::button size="sm" variant="secondary">Action</x-comp::button>
    </x-slot:actions>

    <p>Body content...</p>

    <x-slot:footer>
        Updated 10 minutes ago
    </x-slot:footer>
</x-comp::card>
```

```blade
<x-comp::card as="section" variant="outlined" id="profile-card">
    <p>Semantic section wrapper card.</p>
</x-comp::card>
```

## Styling Customization

Styling priority:

1. `components.card.class.*`
2. per-usage wrapper class via component `class` attribute

Example override:

```php
'components' => [
    'card' => [
        'class' => [
            'header' => [
                'title' => 'text-lg font-semibold text-text-primary',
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
