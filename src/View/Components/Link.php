<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use Indrahulu\LaravelComponents\Concerns\ResolvesLinkAttributes;
use Indrahulu\LaravelComponents\Concerns\ResolvesThemeClasses;

class Link extends Component
{
    use ResolvesLinkAttributes;
    use ResolvesThemeClasses;

    public string $resolvedUrl;

    public string $resolvedVariant;

    public string $resolvedTone;

    public string $resolvedUnderline;

    public string $resolvedUnderlineStyle;

    public string $resolvedUnderlineOffset;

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
        public ?string $url = '#',
        public bool $newTab = false,
        public ?string $target = null,
        public ?string $rel = null,
        public mixed $download = false,
        public string $variant = 'primary',
        public string $tone = 'soft',
        public string $underline = 'hover',
        public string $underlineStyle = 'solid',
        public string $underlineOffset = 'sm',
        public bool $disabled = false,
        public ?string $ariaLabel = null,
        public ?string $icon = null,
        public string $iconPosition = 'leading',
        public bool $iconOnly = false,
    ) {
        $this->resolvedUrl = $this->resolveTrimmedString($this->url) ?? '#';
        $this->resolvedVariant = in_array($this->variant, ['primary', 'secondary', 'success', 'warning', 'info', 'danger'], true)
            ? $this->variant
            : 'primary';
        $this->resolvedTone = in_array($this->tone, ['soft', 'strong'], true) ? $this->tone : 'soft';
        $this->resolvedUnderline = in_array($this->underline, ['hover', 'always', 'never'], true) ? $this->underline : 'hover';
        $this->resolvedUnderlineStyle = in_array($this->underlineStyle, ['solid', 'dashed', 'dotted'], true) ? $this->underlineStyle : 'solid';
        $this->resolvedUnderlineOffset = in_array($this->underlineOffset, ['none', 'sm', 'md', 'lg'], true) ? $this->underlineOffset : 'sm';
        $this->resolvedIcon = $this->resolveTrimmedString($this->icon);
        $this->resolvedIconPosition = in_array($this->iconPosition, ['leading', 'trailing'], true) ? $this->iconPosition : 'leading';
        $this->resolvedIconOnly = $this->iconOnly && filled($this->resolvedIcon);
        $this->resolvedTarget = $this->resolveTargetAttribute($this->target, $this->newTab);
        $this->resolvedRel = $this->resolveRelAttribute($this->rel, $this->resolvedTarget, $this->newTab);
        $this->resolvedDownload = $this->resolveDownloadAttribute($this->download);
        $this->ariaLabel = $this->resolveTrimmedString($this->ariaLabel);
        $this->classMap = $this->resolveClassMap();
    }

    public function render(): View|Closure|string
    {
        return view('laravel-components::components.link');
    }

    /**
     * @return array<string,mixed>
     */
    private function resolveClassMap(): array
    {
        return [
            'base' => $this->resolveClass('components.link.class.base', 'inline-flex items-center gap-1.5 rounded-sm text-sm font-medium transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus-ring'),
            'interaction' => [
                'enabled' => $this->resolveClass('components.link.class.interaction.enabled', 'cursor-pointer'),
                'disabled' => $this->resolveClass('components.link.class.interaction.disabled', 'pointer-events-none cursor-not-allowed opacity-60'),
            ],
            'icon_only' => [
                'enabled' => $this->resolveClass('components.link.class.icon_only.enabled', 'justify-center p-0'),
                'disabled' => $this->resolveClass('components.link.class.icon_only.disabled', 'p-0'),
            ],
            'variant' => [
                'primary' => [
                    'soft' => $this->resolveClass('components.link.class.variant.primary.soft', 'text-[color-mix(in_oklab,var(--brand)_76%,var(--text-secondary)_24%)] hover:text-brand'),
                    'strong' => $this->resolveClass('components.link.class.variant.primary.strong', 'text-brand hover:text-brand-hover'),
                ],
                'secondary' => [
                    'soft' => $this->resolveClass('components.link.class.variant.secondary.soft', 'text-text-secondary hover:text-text-primary'),
                    'strong' => $this->resolveClass('components.link.class.variant.secondary.strong', 'text-text-primary hover:text-[color-mix(in_oklab,var(--text-primary)_82%,var(--info)_18%)]'),
                ],
                'success' => [
                    'soft' => $this->resolveClass('components.link.class.variant.success.soft', 'text-[color-mix(in_oklab,var(--success)_76%,var(--text-secondary)_24%)] hover:text-success'),
                    'strong' => $this->resolveClass('components.link.class.variant.success.strong', 'text-success hover:text-[color-mix(in_oklab,var(--success)_84%,var(--text-primary)_16%)]'),
                ],
                'warning' => [
                    'soft' => $this->resolveClass('components.link.class.variant.warning.soft', 'text-[color-mix(in_oklab,var(--warning)_74%,var(--text-secondary)_26%)] hover:text-warning'),
                    'strong' => $this->resolveClass('components.link.class.variant.warning.strong', 'text-warning hover:text-[color-mix(in_oklab,var(--warning)_84%,var(--text-primary)_16%)]'),
                ],
                'info' => [
                    'soft' => $this->resolveClass('components.link.class.variant.info.soft', 'text-[color-mix(in_oklab,var(--info)_74%,var(--text-secondary)_26%)] hover:text-info'),
                    'strong' => $this->resolveClass('components.link.class.variant.info.strong', 'text-info hover:text-[color-mix(in_oklab,var(--info)_84%,var(--text-primary)_16%)]'),
                ],
                'danger' => [
                    'soft' => $this->resolveClass('components.link.class.variant.danger.soft', 'text-[color-mix(in_oklab,var(--danger)_74%,var(--text-secondary)_26%)] hover:text-danger'),
                    'strong' => $this->resolveClass('components.link.class.variant.danger.strong', 'text-danger hover:text-[color-mix(in_oklab,var(--danger)_84%,var(--text-primary)_16%)]'),
                ],
            ],
            'underline' => [
                'hover' => $this->resolveClass('components.link.class.underline.hover', 'no-underline hover:underline focus-visible:underline'),
                'always' => $this->resolveClass('components.link.class.underline.always', 'underline'),
                'never' => $this->resolveClass('components.link.class.underline.never', 'no-underline hover:no-underline focus-visible:no-underline'),
            ],
            'underline_style' => [
                'solid' => $this->resolveClass('components.link.class.underline_style.solid', 'decoration-solid'),
                'dashed' => $this->resolveClass('components.link.class.underline_style.dashed', 'decoration-dashed'),
                'dotted' => $this->resolveClass('components.link.class.underline_style.dotted', 'decoration-dotted'),
            ],
            'underline_offset' => [
                'none' => $this->resolveClass('components.link.class.underline_offset.none', 'underline-offset-0'),
                'sm' => $this->resolveClass('components.link.class.underline_offset.sm', 'underline-offset-2'),
                'md' => $this->resolveClass('components.link.class.underline_offset.md', 'underline-offset-4'),
                'lg' => $this->resolveClass('components.link.class.underline_offset.lg', 'underline-offset-8'),
            ],
            'icon' => [
                'default' => $this->resolveClass('components.link.class.icon.default', 'h-4 w-4 shrink-0'),
            ],
        ];
    }
}
