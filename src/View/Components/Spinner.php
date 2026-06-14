<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use Indrahulu\LaravelComponents\Concerns\ResolvesThemeClasses;

class Spinner extends Component
{
    use ResolvesThemeClasses;

    public string $resolvedSize;

    public string $resolvedVariant;

    /**
     * @var array<string, mixed>
     */
    public array $classMap = [];

    public function __construct(
        public string $size = 'md',
        public string $variant = 'primary',
        public ?string $label = null,
        public bool $inline = false,
        public ?string $spinnerClass = null,
        public ?string $labelClass = null,
    ) {
        $this->resolvedSize = in_array($this->size, ['sm', 'md', 'lg'], true) ? $this->size : 'md';
        $this->resolvedVariant = in_array($this->variant, ['primary', 'secondary', 'success', 'warning', 'info', 'danger', 'muted', 'inverse'], true)
            ? $this->variant
            : 'primary';
        $this->classMap = $this->resolveClassMap();
    }

    public function render(): View|Closure|string
    {
        return view('laravel-components::components.spinner');
    }

    /**
     * @return array<string, mixed>
     */
    private function resolveClassMap(): array
    {
        return [
            'container' => [
                'inline' => $this->resolveClass('components.spinner.class.container.inline', 'inline-flex items-center gap-2 align-middle'),
                'default' => $this->resolveClass('components.spinner.class.container.default', 'flex w-fit items-center gap-2'),
            ],
            'spinner' => [
                'base' => $this->resolveClass('components.spinner.class.spinner.base', 'inline-block animate-spin rounded-full border-current border-r-transparent'),
                'size' => [
                    'sm' => $this->resolveClass('components.spinner.class.spinner.size.sm', 'h-4 w-4 border-2'),
                    'md' => $this->resolveClass('components.spinner.class.spinner.size.md', 'h-5 w-5 border-2'),
                    'lg' => $this->resolveClass('components.spinner.class.spinner.size.lg', 'h-7 w-7 border-[3px]'),
                ],
                'variant' => [
                    'primary' => $this->resolveClass('components.spinner.class.spinner.variant.primary', 'text-brand'),
                    'secondary' => $this->resolveClass('components.spinner.class.spinner.variant.secondary', 'text-text-secondary'),
                    'success' => $this->resolveClass('components.spinner.class.spinner.variant.success', 'text-success'),
                    'warning' => $this->resolveClass('components.spinner.class.spinner.variant.warning', 'text-warning'),
                    'info' => $this->resolveClass('components.spinner.class.spinner.variant.info', 'text-info'),
                    'danger' => $this->resolveClass('components.spinner.class.spinner.variant.danger', 'text-danger'),
                    'muted' => $this->resolveClass('components.spinner.class.spinner.variant.muted', 'text-text-muted'),
                    'inverse' => $this->resolveClass('components.spinner.class.spinner.variant.inverse', 'text-text-inverse'),
                ],
            ],
            'label' => [
                'base' => $this->resolveClass('components.spinner.class.label.base', 'text-sm'),
                'variant' => [
                    'primary' => $this->resolveClass('components.spinner.class.label.variant.primary', 'text-text-secondary'),
                    'secondary' => $this->resolveClass('components.spinner.class.label.variant.secondary', 'text-text-secondary'),
                    'success' => $this->resolveClass('components.spinner.class.label.variant.success', 'text-success'),
                    'warning' => $this->resolveClass('components.spinner.class.label.variant.warning', 'text-warning'),
                    'info' => $this->resolveClass('components.spinner.class.label.variant.info', 'text-info'),
                    'danger' => $this->resolveClass('components.spinner.class.label.variant.danger', 'text-danger'),
                    'muted' => $this->resolveClass('components.spinner.class.label.variant.muted', 'text-text-muted'),
                    'inverse' => $this->resolveClass('components.spinner.class.label.variant.inverse', 'text-text-inverse'),
                ],
            ],
            'srOnly' => $this->resolveClass('components.spinner.class.sr_only', 'sr-only'),
        ];
    }
}
