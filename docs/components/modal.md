# Modal Component

`x-comp::modal` is a reusable overlay dialog component controlled by global window events (`modal:open`, `modal:close`, `modal:toggle`).

## Component Tag Registration

The tag `<x-comp::modal />` is registered through Blade component namespace in the package service provider.

## Basic Usage

```blade
<x-comp::button
    type="button"
    onclick="window.dispatchEvent(new CustomEvent('modal:open', { detail: { id: 'user-modal' } }))"
>
    Open Modal
</x-comp::button>

<x-comp::modal id="user-modal" title="User Form" description="Complete the fields below.">
    <p>Modal body content</p>
</x-comp::modal>
```

## Props Reference

| Prop | Type | Default | Valid Values / Alternatives | Purpose |
| --- | --- | --- | --- | --- |
| `id` | `string` | required | unique string | Modal identifier for global event matching. |
| `title` | `?string` | `null` | text or `null` | Built-in header title. |
| `description` | `?string` | `null` | text or `null` | Built-in header description. |
| `size` | `string` | `md` | `sm`, `md`, `lg` (fallback `md`) | Modal panel max width. |
| `closeOnEscape` | `bool` | `true` | `true` / `false` | Allows escape key to close modal. |
| `closeOnBackdrop` | `bool` | `true` | `true` / `false` | Allows backdrop click to close modal. |
| `showCloseButton` | `bool` | `true` | `true` / `false` | Shows close button in built-in header. |
| `initiallyOpen` | `bool` | `false` | `true` / `false` | Opens modal on initial render. |
| `lockScroll` | `bool` | `true` | `true` / `false` | Locks body scroll while modal is open (effective in `modal` scroll mode). |
| `scrollMode` | `string` | `modal` | `modal`, `body` (fallback `modal`) | Controls scroll container behavior. |
| `allowPanelOverflow` | `bool` | `false` | `true` / `false` | Forces panel overflow visible (useful for nested popovers/dropdowns). |
| `onOpen` | `?string` | `null` | Alpine expression or `null` | Hook expression executed on open. |
| `onClose` | `?string` | `null` | Alpine expression or `null` | Hook expression executed on close. |
| `ariaLabelledBy` | `?string` | `null` | id reference or `null` | Overrides dialog `aria-labelledby`. |
| `ariaDescribedBy` | `?string` | `null` | id reference or `null` | Overrides dialog `aria-describedby`. |

## Fallback and Resolution Rules

1. `size` falls back to `md` when invalid.
2. `scrollMode` falls back to `modal` when invalid.
3. `lockScroll` is ignored when `scrollMode="body"` and resolved to `false`.
4. Panel overflow is visible when `scrollMode="body"` or `allowPanelOverflow=true`.
5. `aria-labelledby` resolves as:
   - `ariaLabelledBy` prop
   - generated title id (`{id}-title`) when title exists
6. `aria-describedby` resolves as:
   - `ariaDescribedBy` prop
   - generated description id (`{id}-description`) when description exists
7. Header renders when one exists:
   - `header` slot
   - `title`
   - `description`
   - `showCloseButton=true`

## Attribute Forwarding

- This component does not expose generic attribute forwarding to internal modal elements.
- Modal wiring relies on explicit props and slots.

## Usage Examples

```blade
<x-comp::modal id="confirm-delete" title="Delete Item" size="sm">
    <p>Are you sure?</p>

    <x-slot:footer>
        <div class="flex justify-end gap-2">
            <x-comp::button
                type="button"
                variant="secondary"
                onclick="window.dispatchEvent(new CustomEvent('modal:close', { detail: { id: 'confirm-delete' } }))"
            >
                Cancel
            </x-comp::button>
            <x-comp::button type="button" variant="danger">Delete</x-comp::button>
        </div>
    </x-slot:footer>
</x-comp::modal>
```

```blade
<x-comp::modal
    id="payload-modal"
    onOpen="$dispatch('modal-opened', { id: $id, payload: $payload })"
    onClose="$dispatch('modal-closed', { id: $id })"
>
    <p>Modal with lifecycle hooks</p>
</x-comp::modal>
```

## Styling Customization

Styling priority:

1. `components.modal.class.*`
2. published view override (`laravel-components-views`) for structural changes

Example override:

```php
'components' => [
    'modal' => [
        'class' => [
            'panel' => [
                'size' => [
                    'md' => 'max-w-3xl',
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

- AlpineJS is required for modal interaction (`x-data`, event listeners, transition handling).


For setup and theming integration details, use `README.md` (Quick Start) and `docs/theming/theme-contract.md`.

