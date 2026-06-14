<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use Indrahulu\LaravelComponents\Concerns\ResolvesThemeClasses;
use Indrahulu\LaravelComponents\Concerns\ResolvesTrimmedStrings;

class Card extends Component
{
    use ResolvesThemeClasses;
    use ResolvesTrimmedStrings;

    public string $resolvedVariant;

    public string $resolvedTone;

    public string $resolvedTag;

    public ?string $resolvedTitle;

    public ?string $resolvedSubtitle;

    /**
     * @var array<string,mixed>
     */
    public array $classMap = [];

    public function __construct(
        public ?string $title = null,
        public ?string $subtitle = null,
        public string $variant = 'default',
        public string $tone = 'soft',
        public string $as = 'article',
    ) {
        $this->resolvedVariant = in_array($this->variant, ['default', 'muted', 'outlined', 'success', 'warning', 'info', 'danger'], true)
            ? $this->variant
            : 'default';
        $this->resolvedTone = in_array($this->tone, ['soft', 'strong'], true) ? $this->tone : 'soft';
        $this->resolvedTag = $this->resolveTag($this->as);
        $this->resolvedTitle = $this->resolveTrimmedString($this->title);
        $this->resolvedSubtitle = $this->resolveTrimmedString($this->subtitle);
        $this->classMap = $this->resolveClassMap();
    }

    public function render(): View|Closure|string
    {
        return view('laravel-components::components.card');
    }

    /**
     * @return array<string,mixed>
     */
    private function resolveClassMap(): array
    {
        return [
            'base' => $this->resolveClass('components.card.class.base', 'group relative overflow-hidden rounded-lg border transition duration-300 ease-out focus-within:shadow-[0_14px_36px_color-mix(in_oklab,var(--bg-overlay)_18%,transparent)] hover:shadow-[0_14px_36px_color-mix(in_oklab,var(--bg-overlay)_18%,transparent)]'),
            'variant' => [
                'default' => [
                    'soft' => $this->resolveClass('components.card.class.variant.default.soft', 'border-border-default bg-bg-surface shadow-[0_10px_24px_color-mix(in_oklab,var(--bg-overlay)_12%,transparent)]'),
                    'strong' => $this->resolveClass('components.card.class.variant.default.strong', 'border-border-default bg-bg-surface shadow-[0_10px_24px_color-mix(in_oklab,var(--bg-overlay)_12%,transparent)]'),
                ],
                'muted' => [
                    'soft' => $this->resolveClass('components.card.class.variant.muted.soft', 'border-border-default bg-bg-surface-muted shadow-[0_8px_22px_color-mix(in_oklab,var(--bg-overlay)_10%,transparent)]'),
                    'strong' => $this->resolveClass('components.card.class.variant.muted.strong', 'border-border-default bg-bg-surface-muted shadow-[0_8px_22px_color-mix(in_oklab,var(--bg-overlay)_10%,transparent)]'),
                ],
                'outlined' => [
                    'soft' => $this->resolveClass('components.card.class.variant.outlined.soft', 'border-border-strong bg-bg-page shadow-[0_8px_20px_color-mix(in_oklab,var(--bg-overlay)_8%,transparent)]'),
                    'strong' => $this->resolveClass('components.card.class.variant.outlined.strong', 'border-border-strong bg-bg-page shadow-[0_8px_20px_color-mix(in_oklab,var(--bg-overlay)_8%,transparent)]'),
                ],
                'success' => [
                    'soft' => $this->resolveClass('components.card.class.variant.success.soft', 'border-[color-mix(in_oklab,var(--success)_30%,var(--border-default)_70%)] bg-success-soft shadow-[0_10px_24px_color-mix(in_oklab,var(--success)_8%,transparent)]'),
                    'strong' => $this->resolveClass('components.card.class.variant.success.strong', 'border-[color-mix(in_oklab,var(--success)_56%,var(--border-default)_44%)] bg-[color-mix(in_oklab,var(--success-soft)_62%,var(--success)_38%)] shadow-[0_12px_28px_color-mix(in_oklab,var(--success)_14%,transparent)]'),
                ],
                'warning' => [
                    'soft' => $this->resolveClass('components.card.class.variant.warning.soft', 'border-[color-mix(in_oklab,var(--warning)_30%,var(--border-default)_70%)] bg-warning-soft shadow-[0_10px_24px_color-mix(in_oklab,var(--warning)_8%,transparent)]'),
                    'strong' => $this->resolveClass('components.card.class.variant.warning.strong', 'border-[color-mix(in_oklab,var(--warning)_56%,var(--border-default)_44%)] bg-[color-mix(in_oklab,var(--warning-soft)_62%,var(--warning)_38%)] shadow-[0_12px_28px_color-mix(in_oklab,var(--warning)_14%,transparent)]'),
                ],
                'info' => [
                    'soft' => $this->resolveClass('components.card.class.variant.info.soft', 'border-[color-mix(in_oklab,var(--info)_30%,var(--border-default)_70%)] bg-info-soft shadow-[0_10px_24px_color-mix(in_oklab,var(--info)_8%,transparent)]'),
                    'strong' => $this->resolveClass('components.card.class.variant.info.strong', 'border-[color-mix(in_oklab,var(--info)_56%,var(--border-default)_44%)] bg-[color-mix(in_oklab,var(--info-soft)_62%,var(--info)_38%)] shadow-[0_12px_28px_color-mix(in_oklab,var(--info)_14%,transparent)]'),
                ],
                'danger' => [
                    'soft' => $this->resolveClass('components.card.class.variant.danger.soft', 'border-[color-mix(in_oklab,var(--danger)_30%,var(--border-default)_70%)] bg-danger-soft shadow-[0_10px_24px_color-mix(in_oklab,var(--danger)_8%,transparent)]'),
                    'strong' => $this->resolveClass('components.card.class.variant.danger.strong', 'border-[color-mix(in_oklab,var(--danger)_56%,var(--border-default)_44%)] bg-[color-mix(in_oklab,var(--danger-soft)_62%,var(--danger)_38%)] shadow-[0_12px_28px_color-mix(in_oklab,var(--danger)_14%,transparent)]'),
                ],
            ],
            'highlight_line' => [
                'default' => $this->resolveClass('components.card.class.highlight_line.default', 'bg-[linear-gradient(90deg,var(--border-default),var(--border-strong),var(--border-default))]'),
                'muted' => $this->resolveClass('components.card.class.highlight_line.muted', 'bg-[linear-gradient(90deg,var(--border-default),var(--border-strong),var(--border-default))]'),
                'outlined' => $this->resolveClass('components.card.class.highlight_line.outlined', 'bg-[linear-gradient(90deg,var(--border-default),var(--border-strong),var(--border-default))]'),
                'success' => $this->resolveClass('components.card.class.highlight_line.success', 'bg-[linear-gradient(90deg,var(--success-soft),var(--success),var(--success-soft))]'),
                'warning' => $this->resolveClass('components.card.class.highlight_line.warning', 'bg-[linear-gradient(90deg,var(--warning-soft),var(--warning),var(--warning-soft))]'),
                'info' => $this->resolveClass('components.card.class.highlight_line.info', 'bg-[linear-gradient(90deg,var(--info-soft),var(--info),var(--info-soft))]'),
                'danger' => $this->resolveClass('components.card.class.highlight_line.danger', 'bg-[linear-gradient(90deg,var(--danger-soft),var(--danger),var(--danger-soft))]'),
            ],
            'padding' => [
                'with_header' => $this->resolveClass('components.card.class.padding.with_header', 'px-5 pb-5 pt-4'),
                'without_header' => $this->resolveClass('components.card.class.padding.without_header', 'p-5'),
            ],
            'header' => [
                'container' => $this->resolveClass('components.card.class.header.container', 'mb-4 flex items-start justify-between gap-3 border-b border-border-default pb-3'),
                'text_wrap' => $this->resolveClass('components.card.class.header.text_wrap', 'space-y-0.5'),
                'title' => $this->resolveClass('components.card.class.header.title', 'text-base font-semibold text-text-primary'),
                'subtitle' => $this->resolveClass('components.card.class.header.subtitle', 'text-sm text-text-muted'),
                'actions' => $this->resolveClass('components.card.class.header.actions', 'shrink-0'),
            ],
            'body' => $this->resolveClass('components.card.class.body', 'text-text-secondary'),
            'footer' => $this->resolveClass('components.card.class.footer', 'mt-4 border-t border-border-default pt-3 text-sm text-text-muted'),
        ];
    }

    private function resolveTag(string $tag): string
    {
        return in_array($tag, ['article', 'section', 'div', 'aside'], true) ? $tag : 'article';
    }
}
