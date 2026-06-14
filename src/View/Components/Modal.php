<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use Indrahulu\LaravelComponents\Concerns\ResolvesThemeClasses;
use Indrahulu\LaravelComponents\Concerns\ResolvesTrimmedStrings;

class Modal extends Component
{
    use ResolvesThemeClasses;
    use ResolvesTrimmedStrings;

    public ?string $resolvedTitle;

    public ?string $resolvedDescription;

    public string $resolvedSize;

    public string $resolvedScrollMode;

    public bool $resolvedLockScroll;

    public bool $resolvedUsePanelOverflowVisible;

    public string $resolvedTitleId;

    public string $resolvedDescriptionId;

    public ?string $resolvedLabelledBy;

    public ?string $resolvedDescribedBy;

    /**
     * @var array<string,mixed>
     */
    public array $classMap = [];

    /**
     * @var array<string,mixed>
     */
    public array $componentConfig = [];

    public function __construct(
        public string $id,
        public ?string $title = null,
        public ?string $description = null,
        public string $size = 'md',
        public bool $closeOnEscape = true,
        public bool $closeOnBackdrop = true,
        public bool $showCloseButton = true,
        public bool $initiallyOpen = false,
        public bool $lockScroll = true,
        public string $scrollMode = 'modal',
        public bool $allowPanelOverflow = false,
        public ?string $onOpen = null,
        public ?string $onClose = null,
        public ?string $ariaLabelledBy = null,
        public ?string $ariaDescribedBy = null,
    ) {
        $this->resolvedTitle = $this->resolveTrimmedString($this->title);
        $this->resolvedDescription = $this->resolveTrimmedString($this->description);
        $this->resolvedSize = in_array($this->size, ['sm', 'md', 'lg'], true) ? $this->size : 'md';
        $this->resolvedScrollMode = in_array($this->scrollMode, ['body', 'modal'], true) ? $this->scrollMode : 'modal';
        $this->resolvedLockScroll = $this->resolvedScrollMode === 'modal' ? $this->lockScroll : false;
        $this->resolvedUsePanelOverflowVisible = $this->resolvedScrollMode === 'body' || $this->allowPanelOverflow;

        $this->resolvedTitleId = "{$this->id}-title";
        $this->resolvedDescriptionId = "{$this->id}-description";
        $this->resolvedLabelledBy = $this->resolveTrimmedString($this->ariaLabelledBy)
            ?? (filled($this->resolvedTitle) ? $this->resolvedTitleId : null);
        $this->resolvedDescribedBy = $this->resolveTrimmedString($this->ariaDescribedBy)
            ?? (filled($this->resolvedDescription) ? $this->resolvedDescriptionId : null);

        $this->onOpen = $this->resolveTrimmedString($this->onOpen);
        $this->onClose = $this->resolveTrimmedString($this->onClose);
        $this->classMap = $this->resolveClassMap();
        $this->componentConfig = [
            'id' => $this->id,
            'initiallyOpen' => $this->initiallyOpen,
            'lockScroll' => $this->resolvedLockScroll,
            'closeOnBackdrop' => $this->closeOnBackdrop,
            'closeOnEscape' => $this->closeOnEscape,
            'onOpenExpression' => $this->onOpen,
            'onCloseExpression' => $this->onClose,
            'panelTransitionDuration' => 200,
        ];
    }

    public function render(): View|Closure|string
    {
        return view('laravel-components::components.modal');
    }

    /**
     * @return array<string,mixed>
     */
    private function resolveClassMap(): array
    {
        return [
            'root' => $this->resolveClass('components.modal.class.root', 'fixed inset-0 z-50 pointer-events-none'),
            'overlay' => $this->resolveClass('components.modal.class.overlay', 'pointer-events-auto absolute inset-0 bg-bg-overlay backdrop-blur-[2px]'),
            'viewport' => [
                'base' => $this->resolveClass('components.modal.class.viewport.base', 'relative h-full p-3 sm:p-4'),
                'scroll' => [
                    'modal' => $this->resolveClass('components.modal.class.viewport.scroll.modal', 'overflow-hidden'),
                    'body' => $this->resolveClass('components.modal.class.viewport.scroll.body', 'overflow-y-auto'),
                ],
            ],
            'align' => $this->resolveClass('components.modal.class.align', 'flex min-h-full justify-center items-start pt-4 sm:pt-6'),
            'panel' => [
                'base' => $this->resolveClass('components.modal.class.panel.base', 'pointer-events-auto w-full max-h-[calc(100vh-2rem)] rounded-lg border border-border-default bg-bg-surface-muted shadow-[0_18px_42px_color-mix(in_oklab,var(--bg-overlay)_24%,transparent)]'),
                'size' => [
                    'sm' => $this->resolveClass('components.modal.class.panel.size.sm', 'max-w-md'),
                    'md' => $this->resolveClass('components.modal.class.panel.size.md', 'max-w-2xl'),
                    'lg' => $this->resolveClass('components.modal.class.panel.size.lg', 'max-w-4xl'),
                ],
                'overflow' => [
                    'hidden' => $this->resolveClass('components.modal.class.panel.overflow.hidden', 'overflow-hidden'),
                    'visible' => $this->resolveClass('components.modal.class.panel.overflow.visible', 'overflow-visible'),
                ],
            ],
            'header' => [
                'container' => $this->resolveClass('components.modal.class.header.container', 'flex items-start justify-between gap-3 border-b border-border-strong px-5 pb-3 pt-4'),
                'text_wrap' => $this->resolveClass('components.modal.class.header.text_wrap', 'space-y-1'),
                'title' => $this->resolveClass('components.modal.class.header.title', 'text-base font-semibold text-text-primary'),
                'description' => $this->resolveClass('components.modal.class.header.description', 'text-sm text-text-muted'),
            ],
            'close_button' => $this->resolveClass('components.modal.class.close_button', 'inline-flex h-8 w-8 cursor-pointer items-center justify-center rounded-sm text-text-muted transition hover:text-text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus-ring'),
            'content' => [
                'base' => $this->resolveClass('components.modal.class.content.base', 'px-5 py-4 text-sm text-text-secondary'),
                'scroll' => [
                    'modal' => $this->resolveClass('components.modal.class.content.scroll.modal', 'max-h-[calc(100vh-12rem)] overflow-y-auto'),
                    'body' => $this->resolveClass('components.modal.class.content.scroll.body', 'max-h-none overflow-visible'),
                ],
            ],
            'footer' => $this->resolveClass('components.modal.class.footer', 'border-t border-border-strong px-5 py-3 text-sm text-text-muted'),
            'sr_only' => $this->resolveClass('components.modal.class.sr_only', 'sr-only'),
        ];
    }
}
