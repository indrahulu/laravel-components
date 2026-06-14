# Layout Default Practical Guide

This guide is for teams that want to reuse the package starter layout quickly, then customize it safely.

## Publish Starter Layout

```bash
php artisan vendor:publish --tag=laravel-components-layouts
```

Published file:

- `resources/views/layout/default.blade.php`

Use in pages:

```blade
@extends('layout.default')

@section('windowTitle', 'Dashboard')
@section('pageTitle', 'Dashboard')
@section('pageSubtitle', 'Ringkasan aktivitas terbaru')

@section('content')
    <x-comp::card title="Welcome">
        Layout starter is active.
    </x-comp::card>
@endsection
```

## Quick Customization Recipes

### 1. Define Sidebar Menu

```blade
@section('sidebarMenu')
    <a href="{{ route('dashboard') }}" class="block rounded-sm px-3 py-2 text-sm text-text-secondary hover:bg-bg-surface-muted hover:text-text-primary">
        Dashboard
    </a>
    <a href="{{ route('reports.index') }}" class="block rounded-sm px-3 py-2 text-sm text-text-secondary hover:bg-bg-surface-muted hover:text-text-primary">
        Reports
    </a>
@endsection
```

### 2. Define User Menu

```blade
@section('userMenu')
    <div class="flex items-center gap-2">
        <span class="text-sm text-text-secondary">{{ auth()->user()?->name }}</span>
        <x-comp::button variant="secondary" tone="soft" size="sm">Profile</x-comp::button>
    </div>
@endsection
```

### 3. Control Window Title and Meta

```blade
@section('windowTitle', 'Users')
@section('metaDescription', 'User management page')
@section('favicon', asset('images/brand/favicon-admin.ico'))
```

### 4. Inject Extra Head and Scripts

```blade
@push('head')
    <meta name="robots" content="noindex">
@endpush

@push('scripts')
    <script>
        window.currentSection = 'users';
    </script>
@endpush
```

## Theme and Styling Notes

- Layout starter intentionally uses semantic utilities (`bg-bg-*`, `text-text-*`, `border-border-*`) to stay aligned with package theme contract.
- To change colors globally, customize CSS variables in your host `resources/css/vendor/laravel-components-theme.css`.
- To change only this layout structure or spacing, edit `resources/views/layout/default.blade.php` directly after publish.
