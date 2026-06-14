# Theme Contract

This package resolves styling from `config/laravel-components.php` using active-theme paths.

## Config Shape

```php
return [
    'theme' => [
        'active' => 'default',
    ],
    'themes' => [
        'default' => [
            'tokens' => [
                // shared utility fragments
            ],
            'components' => [
                // per-component class map
            ],
            'behavior' => [
                // non-class settings (example: table_index rows_per_page)
            ],
        ],
    ],
];
```

Runtime lookup order:

1. `laravel-components.themes.{theme.active}.{path}`
2. Component fallback defined in PHP class when missing/invalid.

Legacy root paths such as `laravel-components.tokens.*` and `laravel-components.components.*` are not read.
Exception: `laravel-components.utilities.index.rows_per_page.*` is still used as fallback for table rows-per-page behavior.

## Semantic Utility Namespace (Default Theme)

Default theme class map expects these semantic utility groups to exist in host CSS build:

- `bg-bg-*`: `bg-bg-page`, `bg-bg-surface`, `bg-bg-surface-muted`, `bg-bg-overlay`
- `text-text-*`: `text-text-primary`, `text-text-secondary`, `text-text-muted`, `text-text-inverse`
- `border-border-*`: `border-border-default`, `border-border-strong`
- Status/brand utilities: `text-brand`, `bg-brand`, `bg-brand-soft`, `text-success`, `bg-success`, `bg-success-soft`, `text-warning`, `bg-warning`, `bg-warning-soft`, `text-danger`, `bg-danger`, `bg-danger-soft`, `text-info`, `bg-info`, `bg-info-soft`
- Focus ring utility: `focus-visible:ring-focus-ring`

## CSS Variables Used by Default Theme

Default class map also uses CSS variables in arbitrary values:

- `--bg-overlay`, `--bg-surface`, `--bg-surface-muted`
- `--text-primary`, `--text-secondary`, `--text-muted`, `--text-inverse`
- `--border-default`, `--border-strong`
- `--brand`, `--brand-hover`, `--brand-soft`
- `--success`, `--success-soft`
- `--warning`, `--warning-soft`
- `--danger`, `--danger-soft`
- `--info`, `--info-soft`
- `--focus-ring`

## Publishable Theme Assets

Publish package theme assets:

```bash
php artisan vendor:publish --tag=laravel-components-theme
php artisan vendor:publish --tag=laravel-components-safelist
```

Expected host output:

- `resources/css/vendor/laravel-components-theme.css`
- `resources/css/safelist/laravel-components.txt`

Import and source in host `resources/css/app.css`:

```css
@import './vendor/laravel-components-theme.css';

@source '../../vendor/indrahulu/laravel-components/resources/views/**/*.blade.php';
@source './safelist/laravel-components.txt';
```

When developing against a local package path (not vendor), point `@source` to that local package views path instead.

## Helper Commands

```bash
php artisan laravel-components:setup-tailwind
php artisan laravel-components:doctor
php artisan laravel-components:generate-safelist
```

- `setup-tailwind` inserts required `@import`/`@source` lines in host CSS entry file.
- `doctor` validates publish artifacts, active theme config, and CSS integration lines.
- `generate-safelist` regenerates sorted unique safelist entries from active theme config.

## Safelist Maintenance

Regenerate safelist whenever default theme class map changes (tokens/components/behavior values containing classes):

```bash
php artisan laravel-components:generate-safelist --output=resources/css/safelist/laravel-components.txt
```

Recommended release checklist:

1. Regenerate safelist.
2. Run package tests.
3. Confirm docs snippets still match actual publish tags and command names.
