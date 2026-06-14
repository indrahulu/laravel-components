# Layout Default Reference

Reference for `resources/views/layout/default.blade.php` starter layout.

## Publish Tag

```bash
php artisan vendor:publish --tag=laravel-components-layouts
```

## View Name and Usage

- Namespaced package view: `laravel-components::layout.default`
- Typical app usage after publish: `@extends('layout.default')`

## Sections

| Section | Type | Default | Purpose |
| --- | --- | --- | --- |
| `windowTitle` | string | `config('app.name')` | Browser title prefix. |
| `pageTitle` | string | `config('app.name')` | Visible title in top header. |
| `pageSubtitle` | string | empty | Subtitle under `pageTitle`. |
| `metaDescription` | string | empty | Optional meta description tag. |
| `favicon` | string | `/favicon.ico` | Favicon URL/path. |
| `sidebarHeader` | html | empty | Optional top area above sidebar menu. |
| `sidebarMenu` | html | fallback single Dashboard link | Sidebar navigation content. |
| `userMenu` | html | fallback small button | Right side header action/menu. |
| `content` | html | required by page | Main page content. |

## Stacks

| Stack | Position | Purpose |
| --- | --- | --- |
| `head` | end of `<head>` | Add custom tags/scripts/styles in head. |
| `scripts` | before `</body>` | Add page-level scripts. |

## Automatic Vite Include Behavior

The starter layout calls:

```blade
@vite(['resources/css/app.css', 'resources/js/app.js'])
```

only when one of these exists:

- `public/build/manifest.json`
- `public/hot`

This avoids runtime errors when assets are not built yet.

## Structural Slots

- Sidebar is desktop-only (`lg:block`) and hidden on smaller screens by default.
- Header is sticky (`sticky top-0`) and contains title/subtitle + user menu area.
- Main content container is centered with max width (`max-w-7xl`).

## Semantic Utility Contract Used by Layout

The layout expects these semantic utility namespaces:

- `bg-bg-*`: page/surface backgrounds.
- `text-text-*`: typography roles.
- `border-border-*`: border roles.

See theming contract for full token list:

- `docs/theming/theme-contract.md`

## Recommended Override Order

1. Change values via CSS variables in host theme file.
2. Adjust class utilities directly in published `layout/default.blade.php`.
3. For project-specific advanced behavior, create app-only layout variant (example: `resources/views/layout/admin.blade.php`) extending same section conventions.
