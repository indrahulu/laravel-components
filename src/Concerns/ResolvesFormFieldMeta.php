<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Concerns;

use Illuminate\Support\Str;
use Illuminate\Support\ViewErrorBag;

trait ResolvesFormFieldMeta
{
    protected function resolveDescribedBy(string $id, ?string $hint, bool $hasError): string
    {
        return collect([
            filled($hint) ? "{$id}-hint" : null,
            $hasError ? "{$id}-error" : null,
        ])->filter()->implode(' ');
    }

    protected function resolveFallbackAriaLabel(?string $label, ?string $ariaLabel, string $name): ?string
    {
        if (filled($label)) {
            return null;
        }

        if (filled($ariaLabel)) {
            return $ariaLabel;
        }

        if (! filled($name)) {
            return null;
        }

        return ucwords(str_replace(['_', '-'], ' ', $name));
    }

    protected function resolveFieldErrorMessage(string $key): ?string
    {
        $errors = session('errors');

        if (! $errors) {
            $sharedErrors = app('view')->shared('errors');
            $errors = $sharedErrors instanceof ViewErrorBag ? $sharedErrors : null;
        }

        if (! $errors || ! method_exists($errors, 'first')) {
            return null;
        }

        $message = $errors->first($key);

        return filled($message) ? (string) $message : null;
    }

    protected function resolveFieldId(string|int|null $id, string $name): string
    {
        $rawId = (is_string($id) || is_numeric($id)) ? trim((string) $id) : '';

        if (filled($rawId)) {
            return $rawId;
        }

        $idBase = Str::of($name)
            ->lower()
            ->replaceMatches('/[^a-z0-9_-]+/', '-')
            ->replaceMatches('/-+/', '-')
            ->trim('-')
            ->value();

        $idBase = filled($idBase) ? $idBase : 'field';

        return $idBase.'-'.Str::lower((string) Str::ulid());
    }
}
