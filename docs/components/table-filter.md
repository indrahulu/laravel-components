# Table Filter Component

`x-comp::table-filter` provides a query-string (`GET`) toolbar for list pages with quick search and advanced modal filters.

## Component Tag Registration

The tag `<x-comp::table-filter />` is registered through Blade component namespace in the package service provider.

## Basic Usage

```blade
<x-comp::table-filter
    :modal="[
        'id' => 'modal-user-filter',
        'title' => 'Filter Users',
        'description' => 'Pilih kriteria filter',
    ]"
    :trigger="['size' => 'md']"
    :quick-search="[
        'enabled' => true,
        'placeholder' => 'Search name or email...',
    ]"
    :filters="['items' => $tableFilters]"
/>
```

## Props Reference

| Prop | Type | Default | Valid Values / Alternatives | Purpose |
| --- | --- | --- | --- | --- |
| `modal` | `array` | `[]` | see modal keys below | Modal identity and header content. |
| `trigger` | `array` | `[]` | see trigger keys below | Trigger button configuration. |
| `quickSearch` | `array` | `[]` | see quick-search keys below | Quick search behavior and UI. |
| `filters` | `array` | `[]` | `['items' => [...]]` | Filter controls rendered in modal form. |

### `modal` keys

| Key | Type | Default |
| --- | --- | --- |
| `id` | `string` | `table-filter-modal` |
| `title` | `string` | `Saring Data` |
| `description` | `?string` | `null` |

### `trigger` keys

| Key | Type | Default |
| --- | --- | --- |
| `size` | `?string` | `null` |

### `quickSearch` keys

| Key | Type | Default | Notes |
| --- | --- | --- | --- |
| `enabled` | `bool` | `false` | Enables quick search form. |
| `key` | `string` | `q` | Query parameter key used by search input. |
| `placeholder` | `string` | `Cari data...` | Search input placeholder. |
| `ariaLabel` | `string` | `Pencarian cepat` | A11y label for search input. |
| `submitIcon` | `string` | `lucide-search` | Submit button icon. |
| `width` | `string` | `md` | `sm`, `md`, `lg`, `xl`, `full`. |

## Fallback and Resolution Rules

1. Toolbar rendering is automatic: quick search only, filter only, both, or hidden when both disabled.
2. Invalid filter entries are ignored.
3. Supported `controlType`: `input`, `select`, `select-remote`, `checkbox`.
4. Quick search invalid width falls back to `md` (`w-full sm:w-72`).
5. Active filter trigger state changes automatically (`lucide-sparkles` + active count).
6. Reset URL removes all active filter keys, quick-search key (if enabled), and `page`.
7. Non-filter query params are preserved during submit/reset, including array and nested query structures.
8. For `select-remote`, dependent wiring uses `emitEvent`, `listenEvent`, `parentQueryParam`, `parentInitialValue`.

## Attribute Forwarding

- Root toolbar wrapper forwards generic Blade attributes (`class`, `id`, `data-*`, `wire:*`, `x-*`) via `$attributes`.
- Child controls (`input`, `select`, `checkbox`, `select-remote`) keep their own attribute-forwarding contract.

## Usage Examples

```blade
<x-comp::table-filter
    :modal="['id' => 'modal-unit-filter', 'title' => 'Filter Units']"
    :quick-search="['enabled' => true, 'width' => 'sm']"
    :filters="['items' => []]"
/>
```

```blade
<x-comp::table-filter
    :modal="['id' => 'modal-user-filter', 'title' => 'Filter Users']"
    :filters="['items' => $userFilters]"
    :quick-search="['enabled' => false]"
/>
```

### `filters.items` Structure

```php
[
    [
        'key' => 'status',
        'label' => 'Status',
        'controlType' => 'input|select|select-remote|checkbox',
        'controlOptions' => [
            // depends on controlType
        ],
    ],
]
```

### `controlType: select-remote` options

- `remoteUrl` (required)
- `searchParam`, `httpMethod`, `minChars`, `debounceMs`, `maxResults`
- `optionValuePath`, `optionLabelPath`, `responseDataPath`
- `requestParams`, `cacheStrategy`, `noResultsForTermText`
- `emitEvent`, `listenEvent`, `parentQueryParam`, `parentInitialValue`
- `searchPlaceholder`, `emptySearchText`, `helperNoParent`
- `clearable`, `maxVisibleOptions`, `size`

## Styling Customization

Styling priority:

1. `components.table_filter.class.*`
2. nested component contracts (`input`, `select`, `checkbox`, `select-remote`, `modal`, `button`)
3. published views for structural changes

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

- AlpineJS is required for filter draft state and dependent-select interactions.
- Axios is required for dependent select in `dependencyMode="ajax"` and remote flows.
- Host layout should render `@stack('modals')` so the filter modal is mounted.

