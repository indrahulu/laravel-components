<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Concerns;

trait ResolvesThemeClasses
{
    /**
     * @param  array<int, string|null>  $classes
     */
    protected function combineClasses(array $classes): string
    {
        return collect($classes)
            ->filter(fn (?string $class): bool => is_string($class) && filled(trim($class)))
            ->map(fn (string $class): string => trim($class))
            ->implode(' ');
    }

    protected function resolveTokenClass(string $token, string $fallback): string
    {
        return $this->resolveClass("tokens.{$token}", $fallback);
    }

    protected function resolveClass(string $path, string $fallback): string
    {
        $activeTheme = config('laravel-components.theme.active', 'default');
        $value = config("laravel-components.themes.{$activeTheme}.{$path}");

        if (! is_string($value)) {
            return $fallback;
        }

        $resolved = trim($value);

        return filled($resolved) ? $resolved : $fallback;
    }
}
