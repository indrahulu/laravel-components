# Textarea Component

`x-comp::textarea` adalah komponen textarea reusable untuk Laravel/Livewire.

## Component Tag Registration

Tag `<x-comp::textarea />` diregistrasikan melalui Blade component namespace di service provider package.

## Basic Usage

```blade
<x-comp::textarea
    name="catatan"
    label="Catatan"
    placeholder="Tulis catatan..."
    hint="Maksimal 500 karakter."
/>
```

## Props Reference

| Prop | Type | Default | Valid Values / Alternatives | Purpose |
| --- | --- | --- | --- | --- |
| `name` | `string` | required | any form field key, example `notes`, `user.bio` | Textarea field name and key for `old()`/error bag lookup. |
| `label` | `?string` | `null` | string or `null` | Visual label above textarea. |
| `value` | `mixed` | `null` | string/number/bool/null | Explicit textarea value. Falls back to `old(name)` when `null`. |
| `placeholder` | `?string` | `null` | string or `null` | Placeholder text. |
| `hint` | `?string` | `null` | string or `null` | Helper text below textarea. |
| `required` | `bool` | `false` | `true` / `false` | Adds `required` attribute and required mark on label. |
| `disabled` | `bool` | `false` | `true` / `false` | Disables textarea. |
| `readonly` | `bool` | `false` | `true` / `false` | Sets textarea as read-only. |
| `id` | `string\|int\|null` | `null` | custom id or `null` | Textarea element id. Auto-generated when `null`. |
| `ariaLabel` | `?string` | `null` | string or `null` | Accessibility label when visual label is not provided. |
| `suppressErrorWhenLoading` | `bool` | `false` | `true` / `false` | Hides error text while loading state is active. |
| `loadingTarget` | `?string` | `null` | wire target string or `null` | Overrides loading target for `wire:loading` behavior. |
| `size` | `string` | `md` | `sm`, `md`, `lg` (other values fallback to `md`) | Controls textarea spacing and text size classes. |
| `rows` | `int` | `4` | integer `>= 1` | Number of visible rows. Values below `1` fallback to `1`. |
| `textareaClass` | `?string` | `null` | class string or `null` | Additional classes for `<textarea>` element. |

## Fallback and Resolution Rules

1. Value resolution: `value` has priority; if `null`, fallback to `old(name)`.
2. ID resolution: `id` uses custom value when provided; otherwise auto-generated from `name` + ULID.
3. `aria-label`: applied when `label` is empty; priority `ariaLabel` then fallback from `name`.
4. Size resolution: only `sm`, `md`, `lg` are valid. Other values become `md`.
5. Rows resolution: `rows` is clamped to minimum `1`.

## Attribute Forwarding

- Component `class` applies to wrapper element.
- `textareaClass` applies to `<textarea>`.
- Attributes other than `class` and `wire:target` are forwarded to `<textarea>`, example:
  - `wire:model`
  - `autocomplete`
  - `maxlength`
  - `minlength`
- If `loadingTarget` is not set, component uses forwarded `wire:target` when available.

## Usage Examples

```blade
<x-comp::textarea
    name="description"
    label="Deskripsi"
    rows="6"
    required
/>
```

```blade
<x-comp::textarea
    name="internal_note"
    ariaLabel="Internal Note"
    placeholder="Tulis catatan internal"
/>
```

```blade
<x-comp::textarea
    wire:model="notes"
    name="notes"
    size="sm"
    textareaClass="font-mono"
    maxlength="500"
/>
```

## Styling Customization

Runtime styling priority:

1. global tokens (`radius`, `ring`, `transition`)
2. component override `components.textarea.class.*`
3. prop override `textareaClass`

Example component override in `config/laravel-components.php`:

```php
'components' => [
    'textarea' => [
        'class' => [
            'textarea' => [
                'base' => 'block w-full rounded-lg border bg-white text-gray-900',
                'size' => [
                    'sm' => 'px-3 py-2 text-xs',
                    'md' => 'px-4 py-2.5 text-sm',
                    'lg' => 'px-4 py-3 text-base',
                ],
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
php artisan vendor:publish --tag=laravel-components-theme
php artisan vendor:publish --tag=laravel-components-safelist
php artisan vendor:publish --tag=laravel-components-docs
```

For setup and theming integration details, use `README.md` (Quick Start) and `docs/theming/theme-contract.md`.
