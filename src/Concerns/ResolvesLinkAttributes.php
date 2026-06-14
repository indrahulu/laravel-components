<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Concerns;

trait ResolvesLinkAttributes
{
    use ResolvesTrimmedStrings;

    protected function resolveDownloadAttribute(mixed $download): string|bool
    {
        if ($download === true) {
            return true;
        }

        if (is_string($download) && filled(trim($download))) {
            return trim($download);
        }

        return false;
    }

    protected function resolveRelAttribute(?string $rel, ?string $resolvedTarget, bool $newTab): ?string
    {
        $resolvedRel = $this->resolveTrimmedString($rel);

        if (($resolvedTarget === '_blank' || $newTab) && blank($resolvedRel)) {
            return 'noopener noreferrer';
        }

        return $resolvedRel;
    }

    protected function resolveTargetAttribute(?string $target, bool $newTab): ?string
    {
        $resolvedTarget = $this->resolveTrimmedString($target);

        if ($newTab && blank($resolvedTarget)) {
            return '_blank';
        }

        return $resolvedTarget;
    }
}
