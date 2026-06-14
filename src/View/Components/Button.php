<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use Indrahulu\LaravelComponents\Concerns\ResolvesLinkAttributes;
use Indrahulu\LaravelComponents\Concerns\ResolvesThemeClasses;

class Button extends Component
{
    use ResolvesLinkAttributes;
    use ResolvesThemeClasses;

    public string $resolvedVariant;

    public string $resolvedTone;

    public string $resolvedSize;

    public ?string $resolvedUrl;

    public bool $resolvedIsLinkMode;

    public bool $resolvedIsDisabled;

    public string $resolvedType;

    public ?string $resolvedIcon;

    public string $resolvedIconPosition;

    public bool $resolvedIconOnly;

    public ?string $resolvedTarget;

    public ?string $resolvedRel;

    public string|bool $resolvedDownload;

    /**
     * @var array<string,mixed>
     */
    public array $classMap = [];

    public function __construct(
        public string $variant = 'primary',
        public string $tone = 'strong',
        public string $size = 'md',
        public ?string $url = null,
        public bool $newTab = false,
        public mixed $download = false,
        public ?string $target = null,
        public ?string $rel = null,
        public string $type = 'button',
        public bool $disabled = false,
        public bool $loading = false,
        public bool $fullWidth = false,
        public ?string $ariaLabel = null,
        public ?string $icon = null,
        public string $iconPosition = 'leading',
        public bool $iconOnly = false,
    ) {
        $this->resolvedVariant = in_array($this->variant, ['primary', 'secondary', 'success', 'warning', 'info', 'danger', 'ghost'], true)
            ? $this->variant
            : 'primary';
        $this->resolvedTone = in_array($this->tone, ['soft', 'strong'], true) ? $this->tone : 'strong';
        $this->resolvedSize = in_array($this->size, ['sm', 'md', 'lg'], true) ? $this->size : 'md';
        $this->resolvedUrl = $this->resolveTrimmedString($this->url);
        $this->resolvedIsLinkMode = filled($this->resolvedUrl);
        $this->resolvedIsDisabled = $this->disabled || $this->loading;
        $this->resolvedType = in_array($this->type, ['button', 'submit', 'reset'], true) ? $this->type : 'button';
        $this->resolvedIcon = $this->resolveTrimmedString($this->icon);
        $this->resolvedIconPosition = in_array($this->iconPosition, ['leading', 'trailing'], true) ? $this->iconPosition : 'leading';
        $this->resolvedIconOnly = $this->iconOnly && filled($this->resolvedIcon);
        $this->resolvedTarget = $this->resolveTargetAttribute($this->target, $this->newTab);
        $this->resolvedRel = $this->resolveRelAttribute($this->rel, $this->resolvedTarget, $this->newTab);
        $this->resolvedDownload = $this->resolveDownloadAttribute($this->download);
        $this->classMap = $this->resolveClassMap();
    }

    public function render(): View|Closure|string
    {
        return view('laravel-components::components.button');
    }

    /**
     * @return array<string,mixed>
     */
    private function resolveClassMap(): array
    {
        return [
            'base' => $this->resolveClass('components.button.class.base', 'inline-flex items-center justify-center gap-2 rounded-sm border text-sm font-medium transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus-ring disabled:cursor-not-allowed disabled:opacity-60'),
            'variant' => [
                'primary' => [
                    'soft' => $this->resolveClass('components.button.class.variant.primary.soft', 'border-[color-mix(in_oklab,var(--brand)_30%,var(--border-default)_70%)] bg-brand-soft text-text-primary hover:bg-[color-mix(in_oklab,var(--brand-soft)_78%,var(--brand)_22%)]'),
                    'strong' => $this->resolveClass('components.button.class.variant.primary.strong', 'border-transparent bg-brand text-text-inverse hover:bg-brand-hover'),
                ],
                'secondary' => [
                    'soft' => $this->resolveClass('components.button.class.variant.secondary.soft', 'border-border-default bg-[color-mix(in_oklab,var(--bg-surface-muted)_84%,var(--bg-surface)_16%)] text-text-secondary hover:text-text-primary'),
                    'strong' => $this->resolveClass('components.button.class.variant.secondary.strong', 'border-border-strong bg-bg-surface text-text-primary hover:bg-bg-surface-muted'),
                ],
                'success' => [
                    'soft' => $this->resolveClass('components.button.class.variant.success.soft', 'border-[color-mix(in_oklab,var(--success)_30%,var(--border-default)_70%)] bg-success-soft text-success hover:bg-[color-mix(in_oklab,var(--success-soft)_82%,var(--success)_18%)]'),
                    'strong' => $this->resolveClass('components.button.class.variant.success.strong', 'border-transparent bg-success text-text-inverse hover:opacity-90'),
                ],
                'warning' => [
                    'soft' => $this->resolveClass('components.button.class.variant.warning.soft', 'border-[color-mix(in_oklab,var(--warning)_30%,var(--border-default)_70%)] bg-warning-soft text-warning hover:bg-[color-mix(in_oklab,var(--warning-soft)_82%,var(--warning)_18%)]'),
                    'strong' => $this->resolveClass('components.button.class.variant.warning.strong', 'border-transparent bg-warning text-text-inverse hover:opacity-90'),
                ],
                'info' => [
                    'soft' => $this->resolveClass('components.button.class.variant.info.soft', 'border-[color-mix(in_oklab,var(--info)_30%,var(--border-default)_70%)] bg-info-soft text-info hover:bg-[color-mix(in_oklab,var(--info-soft)_82%,var(--info)_18%)]'),
                    'strong' => $this->resolveClass('components.button.class.variant.info.strong', 'border-transparent bg-info text-text-inverse hover:opacity-90'),
                ],
                'danger' => [
                    'soft' => $this->resolveClass('components.button.class.variant.danger.soft', 'border-[color-mix(in_oklab,var(--danger)_30%,var(--border-default)_70%)] bg-danger-soft text-danger hover:bg-[color-mix(in_oklab,var(--danger-soft)_82%,var(--danger)_18%)]'),
                    'strong' => $this->resolveClass('components.button.class.variant.danger.strong', 'border-transparent bg-danger text-text-inverse hover:opacity-90'),
                ],
                'ghost' => [
                    'soft' => $this->resolveClass('components.button.class.variant.ghost.soft', 'border-transparent bg-transparent text-text-secondary hover:bg-[color-mix(in_oklab,var(--bg-surface-muted)_80%,var(--border-strong)_20%)] hover:text-text-primary'),
                    'strong' => $this->resolveClass('components.button.class.variant.ghost.strong', 'border-transparent bg-transparent text-text-secondary hover:bg-[color-mix(in_oklab,var(--bg-surface-muted)_80%,var(--border-strong)_20%)] hover:text-text-primary'),
                ],
            ],
            'size' => [
                'base' => [
                    'sm' => $this->resolveClass('components.button.class.size.base.sm', 'h-8 px-3 text-xs'),
                    'md' => $this->resolveClass('components.button.class.size.base.md', 'h-9 px-3.5 text-sm'),
                    'lg' => $this->resolveClass('components.button.class.size.base.lg', 'h-10 px-4 text-sm'),
                ],
                'icon_only' => [
                    'sm' => $this->resolveClass('components.button.class.size.icon_only.sm', 'h-8 w-8 p-0'),
                    'md' => $this->resolveClass('components.button.class.size.icon_only.md', 'h-9 w-9 p-0'),
                    'lg' => $this->resolveClass('components.button.class.size.icon_only.lg', 'h-10 w-10 p-0'),
                ],
            ],
            'state' => [
                'disabled' => $this->resolveClass('components.button.class.state.disabled', 'pointer-events-none cursor-not-allowed opacity-60'),
                'enabled' => $this->resolveClass('components.button.class.state.enabled', 'cursor-pointer'),
                'full_width' => $this->resolveClass('components.button.class.state.full_width', 'w-full'),
            ],
            'icon' => [
                'default' => $this->resolveClass('components.button.class.icon.default', 'h-4 w-4 shrink-0'),
                'loading' => $this->resolveClass('components.button.class.icon.loading', 'h-4 w-4 shrink-0 animate-spin'),
            ],
        ];
    }
}
