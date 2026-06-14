<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use Indrahulu\LaravelComponents\Console\Commands\DoctorCommand;
use Indrahulu\LaravelComponents\Console\Commands\GenerateSafelistCommand;
use Indrahulu\LaravelComponents\Console\Commands\SetupTailwindCommand;

class LaravelComponentsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/laravel-components.php', 'laravel-components');
    }

    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'laravel-components');
        Blade::componentNamespace('Indrahulu\\LaravelComponents\\View\\Components', 'comp');

        if ($this->app->runningInConsole()) {
            $this->commands([
                SetupTailwindCommand::class,
                DoctorCommand::class,
                GenerateSafelistCommand::class,
            ]);

            $this->publishes([
                __DIR__.'/../config/laravel-components.php' => config_path('laravel-components.php'),
            ], 'laravel-components-config');

            $this->publishes([
                __DIR__.'/../resources/views' => resource_path('views/vendor/laravel-components'),
            ], 'laravel-components-views');

            $this->publishes([
                __DIR__.'/../resources/js/components' => public_path('vendor/laravel-components/js'),
            ], 'laravel-components-assets');

            $this->publishes([
                __DIR__.'/../resources/css/laravel-components-theme.css' => resource_path('css/vendor/laravel-components-theme.css'),
            ], 'laravel-components-theme');

            $this->publishes([
                __DIR__.'/../resources/css/safelist/laravel-components.txt' => resource_path('css/safelist/laravel-components.txt'),
            ], 'laravel-components-safelist');

            $this->publishes([
                __DIR__.'/../resources/views/layout/default.blade.php' => resource_path('views/layout/default.blade.php'),
            ], 'laravel-components-layouts');

            $this->publishes([
                __DIR__.'/../resources/skills/laravel-components-development/SKILL.md' => base_path('docs/vendor/laravel-components/skills/laravel-components-development/SKILL.md'),
            ], 'laravel-components-skill');

            $this->publishes([
                __DIR__.'/../docs' => base_path('docs/vendor/laravel-components'),
            ], 'laravel-components-docs');
        }
    }
}
