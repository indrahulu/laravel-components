# Checkbox Component

`x-comp::checkbox` is a reusable boolean/consent control with Laravel old-input fallback, validation-error integration, and accessibility defaults.

## Component Tag Registration

The tag `<x-comp::checkbox />` is registered through Blade component namespace in the package service provider.

## Basic Usage

```blade
<x-comp::checkbox
    name="agree_terms"
    label="I agree with terms"
    description="Required before continuing."
    required
/>
```

## Props Reference

| Prop | Type | Default | Valid Values / Alternatives | Purpose |
| --- | --- | --- | --- | --- |
| `name` | `string` | required | any field name | Input name for submit, old input, and validation error lookup. |
| `label` | `?string` | `null` | text or `null` | Visual label content. |
| `value` | `string` | `1` | any string | Submitted checkbox value when checked. |
| `checked` | `?bool` | `null` | `true`, `false`, `null` | Explicit checked state; when `null`, old input fallback is used. |
| `description` | `?string` | `null` | text or `null` | Secondary helper text under label. |
| `required` | `bool` | `false` | `true` / `false` | Adds `required` attribute and required mark in label. |
| `disabled` | `bool` | `false` | `true` / `false` | Disables checkbox interaction. |
| `id` | `?string` | `null` | explicit id or `null` | Input id override; generated when empty. |
| `ariaLabel` | `?string` | `null` | text or `null` | Accessibility label override, mainly for no-label usage. |
| `suppressErrorWhenLoading` | `bool` | `false` | `true` / `false` | Temporarily hides error visual while Livewire loading is active. |
| `loadingTarget` | `?string` | `null` | Livewire target string or `null` | Explicit loading target override for suppression behavior. |

## Fallback and Resolution Rules

1. `id` uses provided value when filled, otherwise generates `{sanitized-name}-{ulid}`.
2. `checked` resolution priority:
   - explicit `checked` prop (when not `null`)
   - `old(name)` value
   - default `false`
3. Old input array values are matched against `value`.
4. `aria-label` priority:
   - direct attribute `aria-label`
   - prop `ariaLabel`
   - fallback from formatted `name` when visual label is missing
5. Error message is resolved from `$errors->first(name)` and sets:
   - `aria-invalid="true"`
   - error id in `aria-describedby`
   - error border class on visual control
6. `loadingTarget` falls back to inherited `wire:target` attribute when prop is empty.

## Attribute Forwarding

- Non-reserved attributes are forwarded to `<input type="checkbox">`.
- Reserved attributes used internally: `class`, `wire:target`.
- Wrapper-level class override should use component `class` attribute.

## Usage Examples

```blade
<x-comp::checkbox
    name="is_active"
    value="yes"
    :checked="true"
    label="Active"
/>
```

```blade
<x-comp::checkbox
    name="quick_flag"
    ariaLabel="Quick Flag"
    description="Checkbox without visual label."
/>
```

```blade
<x-comp::checkbox
    name="agree_policy"
    label="Agree Policy"
    wire:model="agree_policy"
    suppress-error-when-loading
    loading-target="submit"
/>
```

## Styling Customization

Styling priority:

1. `components.checkbox.class.*`
2. per-usage wrapper class via component `class` attribute

Example override:

```php
'components' => [
    'checkbox' => [
        'class' => [
            'input' => [
                'control' => [
                    'state' => [
                        'default' => 'border-slate-400',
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
php artisan vendor:publish --tag=laravel-components-theme
php artisan vendor:publish --tag=laravel-components-safelist
php artisan vendor:publish --tag=laravel-components-docs
```


For setup and theming integration details, use `README.md` (Quick Start) and `docs/theming/theme-contract.md`.
