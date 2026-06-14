<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Illuminate\Support\ViewErrorBag;
use Illuminate\View\Component;
use Indrahulu\LaravelComponents\Concerns\ResolvesThemeClasses;
use Indrahulu\LaravelComponents\Concerns\ResolvesTrimmedStrings;

class Checkbox extends Component
{
    use ResolvesThemeClasses;
    use ResolvesTrimmedStrings;

    public string $resolvedId;

    public bool $resolvedChecked;

    public ?string $resolvedAriaLabel;

    public ?string $resolvedErrorMessage;

    public bool $resolvedHasError;

    public ?string $resolvedDescription;

    public ?string $resolvedLabel;

    /**
     * @var array<string,mixed>
     */
    public array $classMap = [];

    public function __construct(
        public string $name,
        public ?string $label = null,
        public string $value = '1',
        public ?bool $checked = null,
        public ?string $description = null,
        public bool $required = false,
        public bool $disabled = false,
        public ?string $id = null,
        public ?string $ariaLabel = null,
        public bool $suppressErrorWhenLoading = false,
        public ?string $loadingTarget = null,
    ) {
        $this->resolvedLabel = $this->resolveTrimmedString($this->label);
        $this->resolvedDescription = $this->resolveTrimmedString($this->description);
        $this->resolvedId = $this->resolveId();
        $this->resolvedChecked = $this->resolveChecked();
        $this->resolvedAriaLabel = $this->resolveAriaLabel();
        $this->resolvedErrorMessage = $this->resolveErrorMessage();
        $this->resolvedHasError = filled($this->resolvedErrorMessage);
        $this->loadingTarget = $this->resolveTrimmedString($this->loadingTarget);
        $this->classMap = $this->resolveClassMap();
    }

    public function render(): View|Closure|string
    {
        return view('laravel-components::components.checkbox');
    }

    /**
     * @return array<string,mixed>
     */
    private function resolveClassMap(): array
    {
        return [
            'wrapper' => $this->resolveClass('components.checkbox.class.wrapper', 'space-y-1.5'),
            'label' => [
                'container' => $this->resolveClass('components.checkbox.class.label.container', 'flex items-start gap-2.5'),
                'enabled' => $this->resolveClass('components.checkbox.class.label.enabled', 'cursor-pointer'),
                'disabled' => $this->resolveClass('components.checkbox.class.label.disabled', 'cursor-not-allowed'),
                'text_wrap' => $this->resolveClass('components.checkbox.class.label.text_wrap', 'space-y-1'),
                'text' => $this->resolveClass('components.checkbox.class.label.text', 'block text-sm text-text-primary'),
                'required_mark' => $this->resolveClass('components.checkbox.class.label.required_mark', 'text-danger'),
            ],
            'description' => $this->resolveClass('components.checkbox.class.description', 'block text-xs text-text-secondary'),
            'input' => [
                'native' => $this->resolveClass('components.checkbox.class.input.native', 'peer sr-only'),
                'control' => [
                    'base' => $this->resolveClass('components.checkbox.class.input.control.base', 'mt-0.5 inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-md border bg-bg-surface transition peer-focus-visible:outline-none peer-focus-visible:ring-2 peer-focus-visible:ring-focus-ring peer-checked:border-brand peer-checked:bg-brand peer-checked:[&>svg]:opacity-100 peer-disabled:opacity-70'),
                    'state' => [
                        'default' => $this->resolveClass('components.checkbox.class.input.control.state.default', 'border-border-default'),
                        'error' => $this->resolveClass('components.checkbox.class.input.control.state.error', 'border-danger'),
                    ],
                ],
            ],
            'check_icon' => [
                'svg' => $this->resolveClass('components.checkbox.class.check_icon.svg', 'h-3.5 w-3.5 text-white opacity-0 transition-opacity'),
            ],
            'error' => $this->resolveClass('components.checkbox.class.error', 'text-xs font-medium text-danger'),
        ];
    }

    private function resolveId(): string
    {
        $rawId = is_string($this->id) || is_numeric($this->id) ? trim((string) $this->id) : '';

        if (filled($rawId)) {
            return $rawId;
        }

        $idBase = Str::of($this->name)
            ->lower()
            ->replaceMatches('/[^a-z0-9_-]+/', '-')
            ->replaceMatches('/-+/', '-')
            ->trim('-')
            ->value();

        $idBase = filled($idBase) ? $idBase : 'field';

        return $idBase.'-'.Str::lower((string) Str::ulid());
    }

    private function resolveChecked(): bool
    {
        if ($this->checked !== null) {
            return $this->checked;
        }

        $oldValue = old($this->name);

        if (is_array($oldValue)) {
            return in_array((string) $this->value, array_map('strval', $oldValue), true);
        }

        if ($oldValue !== null) {
            return (string) $oldValue === (string) $this->value
                || in_array((string) $oldValue, ['1', 'true', 'on', 'yes'], true);
        }

        return false;
    }

    private function resolveAriaLabel(): ?string
    {
        $resolvedAriaLabel = $this->resolveTrimmedString($this->ariaLabel);

        if (filled($resolvedAriaLabel)) {
            return $resolvedAriaLabel;
        }

        if (! filled($this->resolvedLabel)) {
            return ucwords(str_replace(['_', '-'], ' ', $this->name));
        }

        return null;
    }

    private function resolveErrorMessage(): ?string
    {
        $sharedErrors = app('view')->shared('errors');

        if (! $sharedErrors instanceof ViewErrorBag) {
            return null;
        }

        $message = $sharedErrors->first($this->name);

        return is_string($message) && filled($message) ? $message : null;
    }
}
