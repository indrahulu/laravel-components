<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @php
        $applicationName = config('app.name', 'Laravel');
        $windowTitle = trim((string) $__env->yieldContent('windowTitle', $applicationName));
        $pageTitle = trim((string) $__env->yieldContent('pageTitle', $applicationName));
        $pageSubtitle = trim((string) $__env->yieldContent('pageSubtitle', ''));
        $metaDescription = trim((string) $__env->yieldContent('metaDescription', ''));
        $favicon = trim((string) $__env->yieldContent('favicon', '/favicon.ico'));
        $fullWindowTitle = $windowTitle === '' ? $applicationName : "{$windowTitle} - {$applicationName}";
        $viteManifestPath = public_path('build/manifest.json');
        $hotFilePath = public_path('hot');
        $shouldLoadVite = file_exists($viteManifestPath) || file_exists($hotFilePath);
    @endphp

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $fullWindowTitle }}</title>

    @if ($metaDescription !== '')
        <meta name="description" content="{{ $metaDescription }}">
    @endif

    <link rel="icon" href="{{ $favicon }}">

    @if ($shouldLoadVite)
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    @stack('head')
</head>
<body class="min-h-screen bg-bg-page text-text-primary antialiased">
    <div class="flex min-h-screen">
        <aside class="hidden w-72 shrink-0 border-r border-border-default bg-bg-surface p-4 lg:block">
            <div class="mb-5">
                @yield('sidebarHeader')
            </div>

            <nav class="space-y-1">
                @hasSection('sidebarMenu')
                    @yield('sidebarMenu')
                @else
                    <a href="#" class="block rounded-sm px-3 py-2 text-sm text-text-secondary transition hover:bg-bg-surface-muted hover:text-text-primary">
                        Dashboard
                    </a>
                @endif
            </nav>
        </aside>

        <div class="flex min-h-screen flex-1 flex-col">
            <header class="sticky top-0 z-30 border-b border-border-default bg-bg-surface/95 px-4 py-3 backdrop-blur sm:px-6">
                <div class="mx-auto flex w-full max-w-7xl items-center justify-between gap-3">
                    <div class="min-w-0">
                        <h1 class="truncate text-base font-semibold text-text-primary sm:text-lg">{{ $pageTitle }}</h1>
                        @if ($pageSubtitle !== '')
                            <p class="truncate text-xs text-text-muted sm:text-sm">{{ $pageSubtitle }}</p>
                        @endif
                    </div>

                    <div class="shrink-0">
                        @hasSection('userMenu')
                            @yield('userMenu')
                        @else
                            <x-comp::button variant="secondary" tone="soft" size="sm" type="button">
                                User
                            </x-comp::button>
                        @endif
                    </div>
                </div>
            </header>

            <main class="flex-1 px-4 py-5 sm:px-6">
                <div class="mx-auto w-full max-w-7xl">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
