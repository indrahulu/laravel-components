# Table Index Component

`x-comp::table-index` renders a consistent data table for index/list pages with sortable headers, value formatting, row actions, and paginator summary controls.

## Component Tag Registration

The tag `<x-comp::table-index />` is registered through Blade component namespace in the package service provider.

## Basic Usage

```blade
<x-comp::table-index
    :data-list="$users"
    :data-columns="$columns"
    :row-actions="$actions"
    :layout="['showIndex' => true]"
    :sorting="['defaultKey' => 'name', 'defaultDirection' => 'asc']"
    :pagination="['mode' => 'auto', 'window' => 2]"
/>
```

## Props Reference

| Prop | Type | Default | Valid Values / Alternatives | Purpose |
| --- | --- | --- | --- | --- |
| `dataList` | `mixed` | required | `Collection`, `Paginator`, array-like | Row source. Can be plain collection/array or Laravel paginator. |
| `dataColumns` | `array` | required | array of column definitions | Defines column labels, value behavior, formatting, links, and sorting. |
| `rowActions` | `array` | `[]` | array of action definitions | Defines row-level actions (`link`, `modal`, `post`). |
| `layout` | `array` | `[]` | see layout keys below | Visual and table structure controls. |
| `sorting` | `array` | `[]` | see sorting keys below | Default sorting behavior. |
| `pagination` | `array` | `[]` | see pagination keys below | Pagination mode/window and rows-per-page behavior. |

### `layout` keys

| Key | Type | Default |
| --- | --- | --- |
| `showIndex` | `bool` | `true` |
| `indexHeader` | `string` | `''` |
| `indexWidth` | `?string` | `null` |
| `cellPaddingX` | `mixed` | `3` |
| `cellPaddingY` | `mixed` | `3` |
| `verticalAlign` | `string` | `middle` |
| `emptyText` | `string` | `Data belum tersedia.` |
| `wrapText` | `bool` | `false` |
| `rowHover` | `bool` | `true` |

### `sorting` keys

| Key | Type | Default |
| --- | --- | --- |
| `defaultKey` | `?string` | `null` |
| `defaultDirection` | `string` | `asc` |

### `pagination` keys

| Key | Type | Default |
| --- | --- | --- |
| `mode` | `string` | `numbered` |
| `window` | `int` | `2` |
| `rows.options` | `array<int>` | from theme behavior config |
| `rows.default` | `int` | from theme behavior config |

## Fallback and Resolution Rules

1. Invalid/empty column entries are skipped (`key` and `label` are required).
2. `sortable=true` is disabled automatically when `sortKey` is missing/invalid.
3. Sort state priority is query params first (`sort`, `dir`), then component defaults from `sorting.*`.
4. Sort direction is always normalized to `asc` or `desc` (invalid values fallback to `asc`).
5. Formatter priority per cell is fixed: `customText` -> `bool` -> `number` -> `datetime` -> `enum` -> plain text.
6. Badge rendering is skipped for boolean value mode.
7. Link rendering in cells is skipped when badge mode is active for that column.
8. Invalid or unauthorized row actions are removed from output (fail-closed).
9. Rows-per-page values resolve from `pagination.rows.*`, then `themes.<active>.behavior.table_index.rows_per_page.*`, then legacy fallback `utilities.index.rows_per_page.*`.
10. Query `rows` is accepted only when it matches allowed options.

## Attribute Forwarding

- The component attribute bag is forwarded to the outer wrapper `<div>`.
- Internal table structure (`<table>`, `<thead>`, `<tbody>`, `<td>`) is controlled by component logic.

## Usage Examples

```blade
<x-comp::table-index
    :data-list="$unitList"
    :data-columns="$unitColumns"
    :sorting="['defaultKey' => 'name', 'defaultDirection' => 'asc']"
    :pagination="['mode' => 'auto']"
/>
```

```blade
<x-comp::table-index
    :data-list="$members"
    :data-columns="$memberColumns"
    :row-actions="$memberActions"
    :layout="['showIndex' => false, 'wrapText' => true]"
/>
```

### `dataColumns` Structure

```php
[
    'key' => 'name',
    'label' => 'Name',

    'nullText' => '-',
    'textAlign' => 'left|center|right',
    'fontWeight' => 'normal|semibold|bold',
    'textColor' => 'text-* utility',
    'cellBackgroundColor' => 'bg-* utility',

    'linkUrl' => fn ($row) => route('users.show', $row->id),
    'linkNewTab' => false,
    'linkVariant' => 'primary|secondary|success|warning|info|danger',
    'linkTone' => 'soft|strong',

    'customText' => fn ($row) => strtoupper((string) $row->name),
    'tooltipText' => fn ($row) => $row->email,
    'tooltipNullText' => '',

    'bool' => false,
    'boolTrueIcon' => 'lucide-check',
    'boolFalseIcon' => 'lucide-x',

    'number' => false,
    'numberPrecision' => 0,
    'numberZeroText' => '-',

    'dateTime' => false,
    'dateTimeFormat' => 'd-m-Y H:i',

    'enum' => false,

    'badge' => false,
    'badgeVariant' => 'primary|secondary|success|warning|info|danger',
    'badgeTone' => 'soft|strong',

    'sortable' => false,
    'sortKey' => 'name',
]
```

### `rowActions` Structure

```php
[
    [
        'type' => 'link',
        'text' => 'Detail',
        'icon' => 'lucide-eye',
        'variant' => 'info',
        'tone' => 'soft',
        'url' => fn ($row) => route('users.show', $row->id),
        'newTab' => false,
        'ability' => 'view',
        'abilityArguments' => null,
    ],
    [
        'type' => 'modal',
        'text' => 'Edit',
        'icon' => 'lucide-pencil',
        'variant' => 'primary',
        'tone' => 'soft',
        'id' => 'user-edit-modal',
        'ability' => ['update', 'manage'],
        'abilityArguments' => fn ($row) => [$row],
    ],
    [
        'type' => 'post',
        'text' => 'Delete',
        'icon' => 'lucide-trash-2',
        'variant' => 'danger',
        'tone' => 'strong',
        'url' => fn ($row) => route('users.destroy', $row->id),
        'confirmTitle' => 'Confirm',
        'confirmText' => 'Are you sure?',
        'ability' => 'delete',
    ],
]
```

### `rowActions` Notes

- `link` and `post` actions require callable `url`.
- `modal` actions require `id`.
- `ability` supports string (`Gate::allows`) or array (`Gate::any`).
- `abilityArguments` accepts `null`, scalar, array, or callable.

## Styling Customization

Table structure classes are configurable via:

- `themes.<theme>.components.table_index.class.*`

Main keys:

- `wrapper`
- `table_wrapper`
- `table`
- `head.row`, `head.cell`, `head.action_cell`
- `body`
- `row.hover`
- `index_cell`
- `empty_cell`
- `row_action.cell`, `row_action.container`
- `footer.*` (pagination/summary/rows control area)

Nested interactive elements still use component contracts from `link`, `badge`, and `select`.
For full markup-level customization, publish and override package views.

## Publish Assets

```bash
php artisan vendor:publish --tag=laravel-components-config
php artisan vendor:publish --tag=laravel-components-views
php artisan vendor:publish --tag=laravel-components-theme
php artisan vendor:publish --tag=laravel-components-safelist
php artisan vendor:publish --tag=laravel-components-docs
```

## Prerequisites

- Host app should provide `<x-icon>` for cell icons, action icons, and pagination controls.
- Alpine.js is required for table row modal/post action handlers.

