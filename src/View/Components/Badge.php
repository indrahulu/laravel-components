<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use Indrahulu\LaravelComponents\Concerns\ResolvesThemeClasses;
use Indrahulu\LaravelComponents\Concerns\ResolvesTrimmedStrings;

class Badge extends Component
{
    use ResolvesThemeClasses;
    use ResolvesTrimmedStrings;

    public string $resolvedVariant;

    public string $resolvedTone;

    public string $resolvedSize;

    public ?string $resolvedIcon;

    /**
     * @var array<string,mixed>
     */
    public array $classMap = [];

    public function __construct(
        public string $variant = 'primary',
        public string $tone = 'soft',
        public string $size = 'md',
        public ?string $icon = null,
        public bool $dot = false,
    ) {
        $this->resolvedVariant = in_array($this->variant, ['primary', 'secondary', 'success', 'warning', 'info', 'danger'], true)
            ? $this->variant
            : 'primary';
        $this->resolvedTone = in_array($this->tone, ['soft', 'strong'], true) ? $this->tone : 'soft';
        $this->resolvedSize = in_array($this->size, ['sm', 'md'], true) ? $this->size : 'md';
        $this->resolvedIcon = $this->resolveTrimmedString($this->icon);
        $this->classMap = $this->resolveClassMap();
    }

    public function render(): View|Closure|string
    {
        return view('laravel-components::components.badge');
    }

    /**
     * @return array<string,mixed>
     */
    private function resolveClassMap(): array
    {
        return [
            'base' => $this->resolveClass('components.badge.class.base', 'inline-flex items-center gap-1.5 rounded-sm border font-medium leading-none'),
            'variant' => [
                'primary' => [
                    'soft' => $this->resolveClass('components.badge.class.variant.primary.soft', 'border-[color-mix(in_oklab,var(--brand)_30%,var(--border-default)_70%)] bg-brand-soft text-text-primary'),
                    'strong' => $this->resolveClass('components.badge.class.variant.primary.strong', 'border-transparent bg-brand text-text-inverse'),
                ],
                'secondary' => [
                    'soft' => $this->resolveClass('components.badge.class.variant.secondary.soft', 'border-border-default bg-[color-mix(in_oklab,var(--bg-surface-muted)_84%,var(--bg-surface)_16%)] text-text-secondary'),
                    'strong' => $this->resolveClass('components.badge.class.variant.secondary.strong', 'border-border-strong bg-bg-surface text-text-primary'),
                ],
                'success' => [
                    'soft' => $this->resolveClass('components.badge.class.variant.success.soft', 'border-[color-mix(in_oklab,var(--success)_30%,var(--border-default)_70%)] bg-success-soft text-success'),
                    'strong' => $this->resolveClass('components.badge.class.variant.success.strong', 'border-transparent bg-success text-text-inverse'),
                ],
                'warning' => [
                    'soft' => $this->resolveClass('components.badge.class.variant.warning.soft', 'border-[color-mix(in_oklab,var(--warning)_30%,var(--border-default)_70%)] bg-warning-soft text-warning'),
                    'strong' => $this->resolveClass('components.badge.class.variant.warning.strong', 'border-transparent bg-warning text-text-inverse'),
                ],
                'info' => [
                    'soft' => $this->resolveClass('components.badge.class.variant.info.soft', 'border-[color-mix(in_oklab,var(--info)_30%,var(--border-default)_70%)] bg-info-soft text-info'),
                    'strong' => $this->resolveClass('components.badge.class.variant.info.strong', 'border-transparent bg-info text-text-inverse'),
                ],
                'danger' => [
                    'soft' => $this->resolveClass('components.badge.class.variant.danger.soft', 'border-[color-mix(in_oklab,var(--danger)_30%,var(--border-default)_70%)] bg-danger-soft text-danger'),
                    'strong' => $this->resolveClass('components.badge.class.variant.danger.strong', 'border-transparent bg-danger text-text-inverse'),
                ],
            ],
            'size' => [
                'sm' => $this->resolveClass('components.badge.class.size.sm', 'h-5 px-2 text-[11px]'),
                'md' => $this->resolveClass('components.badge.class.size.md', 'h-6 px-2.5 text-xs'),
            ],
            'icon' => [
                'sm' => $this->resolveClass('components.badge.class.icon.size.sm', 'h-3 w-3 shrink-0'),
                'md' => $this->resolveClass('components.badge.class.icon.size.md', 'h-3.5 w-3.5 shrink-0'),
            ],
            'dot' => [
                'sm' => $this->resolveClass('components.badge.class.dot.size.sm', 'h-1.5 w-1.5 shrink-0 rounded-full bg-current'),
                'md' => $this->resolveClass('components.badge.class.dot.size.md', 'h-2 w-2 shrink-0 rounded-full bg-current'),
            ],
        ];
    }
}
