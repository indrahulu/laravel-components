<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use Indrahulu\LaravelComponents\Concerns\ResolvesFormFieldMeta;
use Indrahulu\LaravelComponents\Concerns\ResolvesHttpConfig;
use Indrahulu\LaravelComponents\Concerns\ResolvesThemeClasses;
use Indrahulu\LaravelComponents\Concerns\ResolvesTrimmedStrings;

class Select extends Component
{
    use ResolvesFormFieldMeta;
    use ResolvesHttpConfig;
    use ResolvesThemeClasses;
    use ResolvesTrimmedStrings;

    public string $selectId;

    public ?string $errorMessage;

    public bool $hasError;

    public string $resolvedSelectedValue;

    public ?string $resolvedSpinnerLoadingTarget;

    public bool $resolvedStaticDisabled;

    public string $resolvedEmitEvent;

    public string $resolvedListenEvent;

    public string $resolvedAjaxUrl;

    public string $resolvedAjaxParam;

    public string $resolvedAjaxMethod;

    public string $resolvedAjaxDataKey;

    public bool $resolvedAjaxConsumer;

    /**
     * @var array<int, array{value:string,label:string}>
     */
    public array $resolvedOptions = [];

    public string $describedByIds;

    public ?string $resolvedAriaLabel;

    public string $resolvedSize;

    public bool $ajaxCascadeDebugEnabled;

    /**
     * @var array<string, mixed>
     */
    public array $classMap = [];

    public function __construct(
        public string $name,
        public ?string $label = null,
        public array $options = [],
        public mixed $value = null,
        public ?string $placeholder = null,
        public ?string $hint = null,
        public bool $required = false,
        public bool $disabled = false,
        public bool $labelHidden = false,
        public string|int|null $id = null,
        public ?string $ariaLabel = null,
        public bool $suppressErrorWhenLoading = false,
        public ?string $spinnerLoadingTarget = null,
        public ?string $emitEvent = null,
        public ?string $listenEvent = null,
        public ?string $ajaxUrl = null,
        public string $ajaxParam = 'parent_value',
        public string $ajaxMethod = 'GET',
        public string $ajaxDataKey = 'data',
        public string $size = 'md',
        public ?string $selectClass = null,
        public ?string $iconClass = null,
    ) {
        $this->selectId = $this->resolveFieldId($this->id, $this->name);
        $this->errorMessage = filled($this->name) ? $this->resolveFieldErrorMessage($this->name) : null;
        $this->hasError = filled($this->errorMessage);

        $resolvedValue = $this->value ?? old($this->name);
        $this->resolvedSelectedValue = $resolvedValue === null ? '' : (string) $resolvedValue;

        $this->resolvedSpinnerLoadingTarget = $this->resolveTrimmedString($this->spinnerLoadingTarget);
        $this->resolvedStaticDisabled = (bool) $this->disabled;
        $this->resolvedEmitEvent = $this->resolveTrimmedString($this->emitEvent) ?? '';
        $this->resolvedListenEvent = $this->resolveTrimmedString($this->listenEvent) ?? '';
        $this->resolvedAjaxUrl = $this->resolveTrimmedString($this->ajaxUrl) ?? '';
        $this->resolvedAjaxParam = $this->resolveTrimmedString($this->ajaxParam) ?? 'parent_value';
        $this->resolvedAjaxMethod = $this->resolveHttpMethod($this->ajaxMethod);
        $this->resolvedAjaxDataKey = $this->resolveTrimmedString($this->ajaxDataKey) ?? 'data';
        $this->resolvedAjaxConsumer = filled($this->resolvedListenEvent) && filled($this->resolvedAjaxUrl);
        $this->resolvedOptions = $this->normalizeOptions($this->options);

        $this->describedByIds = $this->resolveDescribedBy($this->selectId, $this->hint, $this->hasError);
        $this->resolvedAriaLabel = $this->resolveFallbackAriaLabel($this->label, $this->ariaLabel, $this->name);
        $this->resolvedSize = in_array($this->size, ['sm', 'md', 'lg'], true) ? $this->size : 'md';
        $this->ajaxCascadeDebugEnabled = app()->isLocal() && (bool) config('app.debug');
        $this->classMap = $this->resolveClassMap();
    }

    public function render(): View|Closure|string
    {
        return view('laravel-components::components.select');
    }

    /**
     * @param  array<mixed>  $options
     * @return array<int, array{value:string,label:string}>
     */
    private function normalizeOptions(array $options): array
    {
        return collect($options)
            ->map(function (mixed $option, mixed $optionValue): array {
                if (is_array($option)) {
                    return [
                        'value' => (string) ($option['value'] ?? ''),
                        'label' => (string) ($option['label'] ?? ''),
                    ];
                }

                return [
                    'value' => (string) $optionValue,
                    'label' => (string) $option,
                ];
            })
            ->values()
            ->all();
    }

    /**
     * @return array<string, mixed>
     */
    private function resolveClassMap(): array
    {
        $baseSelectClass = $this->combineClasses([
            'block w-full appearance-none border bg-bg-surface text-text-primary focus-visible:outline-none',
            $this->resolveTokenClass('radius', 'rounded-md'),
            $this->resolveTokenClass('transition', 'transition'),
            $this->resolveTokenClass('ring', 'focus-visible:ring-2 focus-visible:ring-focus-ring'),
        ]);

        return [
            'wrapper' => $this->resolveClass('components.select.class.wrapper', 'space-y-1.5'),
            'label' => $this->resolveClass('components.select.class.label', 'flex items-center gap-2 text-sm font-normal text-text-primary'),
            'requiredMark' => $this->resolveClass('components.select.class.required_mark', 'text-danger'),
            'hint' => $this->resolveClass('components.select.class.hint', 'text-xs text-text-muted'),
            'error' => $this->resolveClass('components.select.class.error', 'text-xs font-medium text-danger'),
            'control' => [
                'container' => $this->resolveClass('components.select.class.control.container', 'relative'),
                'base' => $this->resolveClass('components.select.class.control.base', $baseSelectClass),
                'size' => [
                    'sm' => $this->resolveClass('components.select.class.control.size.sm', 'h-8 px-3 text-xs'),
                    'md' => $this->resolveClass('components.select.class.control.size.md', 'h-9 px-3.5 text-sm'),
                    'lg' => $this->resolveClass('components.select.class.control.size.lg', 'h-10 px-4 text-sm'),
                ],
                'state' => [
                    'default' => $this->resolveClass('components.select.class.control.state.default', 'border-border-default'),
                    'error' => $this->resolveClass('components.select.class.control.state.error', 'border-danger'),
                    'disabled' => $this->resolveClass('components.select.class.control.state.disabled', 'disabled:cursor-not-allowed disabled:opacity-70'),
                ],
            ],
            'icon' => [
                'container' => $this->resolveClass('components.select.class.icon.container', 'pointer-events-none absolute inset-y-0 right-3 inline-flex items-center text-text-muted'),
                'default' => $this->resolveClass('components.select.class.icon.default', 'h-4 w-4'),
            ],
        ];
    }
}
