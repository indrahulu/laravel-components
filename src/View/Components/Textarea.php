<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use Indrahulu\LaravelComponents\Concerns\ResolvesFormFieldMeta;
use Indrahulu\LaravelComponents\Concerns\ResolvesThemeClasses;

class Textarea extends Component
{
    use ResolvesFormFieldMeta;
    use ResolvesThemeClasses;

    public string $textareaId;

    public ?string $errorMessage;

    public bool $hasError;

    public mixed $resolvedValue;

    public string $describedByIds;

    public ?string $resolvedAriaLabel;

    public string $resolvedSize;

    public int $resolvedRows;

    /**
     * @var array<string, mixed>
     */
    public array $classMap = [];

    public function __construct(
        public string $name,
        public ?string $label = null,
        public mixed $value = null,
        public ?string $placeholder = null,
        public ?string $hint = null,
        public bool $required = false,
        public bool $disabled = false,
        public bool $readonly = false,
        public string|int|null $id = null,
        public ?string $ariaLabel = null,
        public bool $suppressErrorWhenLoading = false,
        public ?string $loadingTarget = null,
        public string $size = 'md',
        public int $rows = 4,
        public ?string $textareaClass = null,
    ) {
        $this->textareaId = $this->resolveFieldId($this->id, $this->name);
        $this->errorMessage = filled($this->name) ? $this->resolveFieldErrorMessage($this->name) : null;
        $this->hasError = filled($this->errorMessage);
        $this->resolvedValue = $this->value ?? old($this->name);
        $this->describedByIds = $this->resolveDescribedBy($this->textareaId, $this->hint, $this->hasError);
        $this->resolvedAriaLabel = $this->resolveFallbackAriaLabel($this->label, $this->ariaLabel, $this->name);
        $this->resolvedSize = in_array($this->size, ['sm', 'md', 'lg'], true) ? $this->size : 'md';
        $this->resolvedRows = max(1, $this->rows);
        $this->classMap = $this->resolveClassMap();
    }

    public function render(): View|Closure|string
    {
        return view('laravel-components::components.textarea');
    }

    /**
     * @return array<string, mixed>
     */
    private function resolveClassMap(): array
    {
        $baseTextareaClass = $this->combineClasses([
            'block w-full border bg-bg-surface text-text-primary placeholder:text-text-muted focus-visible:outline-none',
            $this->resolveTokenClass('radius', 'rounded-md'),
            $this->resolveTokenClass('transition', 'transition'),
            $this->resolveTokenClass('ring', 'focus-visible:ring-2 focus-visible:ring-focus-ring'),
        ]);

        return [
            'wrapper' => $this->resolveClass('components.textarea.class.wrapper', 'space-y-1.5'),
            'label' => $this->resolveClass('components.textarea.class.label', 'block text-sm font-normal text-text-primary'),
            'requiredMark' => $this->resolveClass('components.textarea.class.required_mark', 'text-danger'),
            'hint' => $this->resolveClass('components.textarea.class.hint', 'text-xs text-text-muted'),
            'error' => $this->resolveClass('components.textarea.class.error', 'text-xs font-medium text-danger'),
            'textarea' => [
                'base' => $this->resolveClass(
                    'components.textarea.class.textarea.base',
                    $baseTextareaClass
                ),
                'size' => [
                    'sm' => $this->resolveClass('components.textarea.class.textarea.size.sm', 'px-3 py-1.5 text-xs'),
                    'md' => $this->resolveClass('components.textarea.class.textarea.size.md', 'px-3.5 py-2 text-sm'),
                    'lg' => $this->resolveClass('components.textarea.class.textarea.size.lg', 'px-4 py-2.5 text-sm'),
                ],
                'state' => [
                    'default' => $this->resolveClass('components.textarea.class.textarea.state.default', 'border-border-default'),
                    'error' => $this->resolveClass('components.textarea.class.textarea.state.error', 'border-danger'),
                    'disabled' => $this->resolveClass('components.textarea.class.textarea.state.disabled', 'disabled:cursor-not-allowed disabled:opacity-70'),
                ],
            ],
        ];
    }
}
