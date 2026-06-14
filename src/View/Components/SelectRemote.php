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

class SelectRemote extends Component
{
    use ResolvesFormFieldMeta;
    use ResolvesHttpConfig;
    use ResolvesThemeClasses;
    use ResolvesTrimmedStrings;

    public string $selectId;

    public ?string $errorMessage;

    public bool $hasError;

    public string $describedByIds;

    public ?string $resolvedAriaLabel;

    public string $resolvedSelectedValue;

    /**
     * @var array{value:string,label:string}|null
     */
    public ?array $resolvedSelectedOption;

    public string $resolvedSelectTriggerSizeClasses;

    public string $resolvedSearchPlaceholder;

    public string $optionListMaxHeight;

    /**
     * @var array<string,mixed>
     */
    public array $componentConfig;

    /**
     * @var array<string,mixed>
     */
    public array $classMap = [];

    public function __construct(
        public string $name,
        public ?string $label = null,
        public mixed $value = null,
        public mixed $selectedOption = null,
        public ?string $placeholder = 'Pilih opsi',
        public ?string $hint = null,
        public bool $required = false,
        public bool $disabled = false,
        public bool $labelHidden = false,
        public string|int|null $id = null,
        public ?string $ariaLabel = null,
        public ?string $searchPlaceholder = null,
        public ?string $emptySearchText = null,
        public ?string $helperMinCharsText = null,
        public ?string $helperNoParent = null,
        public string $loadingText = 'Memuat...',
        public string $errorText = 'Gagal memuat data',
        public string $retryText = 'Coba lagi',
        public string $remoteUrl = '',
        public string $searchParam = 'filter[search]',
        public string $httpMethod = 'GET',
        public int $minChars = 3,
        public int $debounceMs = 300,
        public int $maxResults = 20,
        public string $optionValuePath = 'id',
        public string $optionLabelPath = 'attributes.label',
        public string $responseDataPath = 'data',
        public array $requestParams = [],
        public string $cacheStrategy = 'memory',
        public ?string $noResultsForTermText = null,
        public ?string $emitEvent = null,
        public ?string $listenEvent = null,
        public ?string $parentQueryParam = null,
        public string|int|null $parentInitialValue = null,
        public bool $clearable = true,
        public bool $clearSearchOnClear = true,
        public int $maxVisibleOptions = 5,
        public string $size = 'md',
    ) {
        $this->selectId = $this->resolveFieldId($this->id, $this->name);
        $this->errorMessage = filled($this->name) ? $this->resolveFieldErrorMessage($this->name) : null;
        $this->hasError = filled($this->errorMessage);
        $this->describedByIds = $this->resolveDescribedBy($this->selectId, $this->hint, $this->hasError);
        $this->resolvedAriaLabel = $this->resolveFallbackAriaLabel($this->label, $this->ariaLabel, $this->name);

        $resolvedValue = $this->value ?? old($this->name);
        $this->resolvedSelectedValue = $resolvedValue === null ? '' : (string) $resolvedValue;
        $this->resolvedSelectedOption = $this->normalizeSelectedOption($this->selectedOption);

        $this->classMap = $this->resolveClassMap();

        $resolvedSize = in_array($this->size, ['sm', 'md', 'lg'], true) ? $this->size : 'md';
        $this->resolvedSelectTriggerSizeClasses = (string) data_get(
            $this->classMap,
            "control.trigger.size.{$resolvedSize}",
            data_get($this->classMap, 'control.trigger.size.md', 'h-9 px-3.5 text-sm')
        );

        $resolvedMaxVisibleOptions = max(1, (int) $this->maxVisibleOptions);
        $this->optionListMaxHeight = ($resolvedMaxVisibleOptions * 2.5).'rem';
        $this->resolvedSearchPlaceholder = $this->resolveText($this->searchPlaceholder, 'Ketik untuk mencari...');

        $resolvedRemoteUrl = $this->resolveTrimmedString($this->remoteUrl) ?? '';
        $resolvedSearchParam = $this->resolveTrimmedString($this->searchParam) ?? 'filter[search]';
        $resolvedHttpMethod = $this->resolveHttpMethod($this->httpMethod);
        $resolvedMinChars = max(1, (int) $this->minChars);
        $resolvedDebounceMs = max(100, (int) $this->debounceMs);
        $resolvedMaxResults = max(1, (int) $this->maxResults);
        $resolvedOptionValuePath = $this->resolveTrimmedString($this->optionValuePath) ?? 'id';
        $resolvedOptionLabelPath = $this->resolveTrimmedString($this->optionLabelPath) ?? 'attributes.label';
        $resolvedResponseDataPath = $this->resolveTrimmedString($this->responseDataPath) ?? 'data';
        $resolvedRequestParams = $this->normalizeScalarMap($this->requestParams);
        $resolvedCacheStrategy = in_array($this->cacheStrategy, ['memory', 'none'], true)
            ? $this->cacheStrategy
            : 'memory';
        $resolvedEmitEvent = $this->resolveTrimmedString($this->emitEvent) ?? '';
        $resolvedListenEvent = $this->resolveTrimmedString($this->listenEvent) ?? '';
        $resolvedParentQueryParam = $this->resolveTrimmedString($this->parentQueryParam) ?? '';
        $resolvedParentInitialValue = (is_string($this->parentInitialValue) || is_numeric($this->parentInitialValue))
            ? trim((string) $this->parentInitialValue)
            : '';

        $this->componentConfig = [
            'selectedValue' => $this->resolvedSelectedValue,
            'selectedOption' => $this->resolvedSelectedOption,
            'emitEventName' => $resolvedEmitEvent,
            'listenEventName' => $resolvedListenEvent,
            'parentQueryParam' => $resolvedParentQueryParam,
            'parentInitialValue' => $resolvedParentInitialValue,
            'parentValue' => '',
            'remoteUrl' => $resolvedRemoteUrl,
            'searchParam' => $resolvedSearchParam,
            'httpMethod' => $resolvedHttpMethod,
            'minChars' => $resolvedMinChars,
            'debounceMs' => $resolvedDebounceMs,
            'maxResults' => $resolvedMaxResults,
            'optionValuePath' => $resolvedOptionValuePath,
            'optionLabelPath' => $resolvedOptionLabelPath,
            'responseDataPath' => $resolvedResponseDataPath,
            'requestParams' => $resolvedRequestParams,
            'cacheStrategy' => $resolvedCacheStrategy,
            'initialIdParam' => 'filter[id]',
            'staticDisabled' => (bool) $this->disabled,
            'clearable' => (bool) $this->clearable,
            'clearSearchOnClear' => (bool) $this->clearSearchOnClear,
            'placeholderText' => $this->resolveText($this->placeholder, 'Pilih opsi'),
            'helperMinCharsText' => $this->resolveText($this->helperMinCharsText, 'Ketik minimal 3 huruf'),
            'helperNoParentText' => $this->resolveText($this->helperNoParent, 'Pilih parent dulu'),
            'loadingText' => $this->resolveText($this->loadingText, 'Memuat...'),
            'emptySearchText' => $this->resolveText($this->noResultsForTermText ?? $this->emptySearchText, 'Tidak ada hasil'),
            'errorText' => $this->resolveText($this->errorText, 'Gagal memuat data'),
            'retryText' => $this->resolveText($this->retryText, 'Coba lagi'),
        ];
    }

    public function render(): View|Closure|string
    {
        return view('laravel-components::components.select-remote');
    }

    private function resolveText(?string $value, string $fallback): string
    {
        if ($value === null) {
            return $fallback;
        }

        $resolved = trim($value);

        return filled($resolved) ? $resolved : $fallback;
    }

    /**
     * @return array{value:string,label:string}|null
     */
    private function normalizeSelectedOption(mixed $option): ?array
    {
        if (! is_array($option)) {
            return null;
        }

        $value = array_key_exists('value', $option) ? trim((string) $option['value']) : '';
        $label = array_key_exists('label', $option) ? trim((string) $option['label']) : '';

        if (! filled($value) || ! filled($label)) {
            return null;
        }

        return [
            'value' => $value,
            'label' => $label,
        ];
    }

    /**
     * @return array<string,mixed>
     */
    private function resolveClassMap(): array
    {
        $triggerBase = $this->combineClasses([
            'flex w-full items-center border bg-bg-surface pr-16 text-left focus-visible:outline-none',
            $this->resolveTokenClass('radius', 'rounded-md'),
            $this->resolveTokenClass('transition', 'transition'),
            $this->resolveTokenClass('ring', 'focus-visible:ring-2 focus-visible:ring-focus-ring'),
            'disabled:cursor-not-allowed disabled:opacity-70',
        ]);

        return [
            'wrapper' => $this->resolveClass('components.select_remote.class.wrapper', 'space-y-1.5'),
            'label' => $this->resolveClass('components.select_remote.class.label', 'flex items-center gap-2 text-sm font-normal text-text-primary'),
            'requiredMark' => $this->resolveClass('components.select_remote.class.required_mark', 'text-danger'),
            'hint' => $this->resolveClass('components.select_remote.class.hint', 'text-xs text-text-muted'),
            'error' => $this->resolveClass('components.select_remote.class.error', 'text-xs font-medium text-danger'),
            'control' => [
                'container' => $this->resolveClass('components.select_remote.class.control.container', 'relative'),
                'trigger' => [
                    'base' => $this->resolveClass('components.select_remote.class.control.trigger.base', $triggerBase),
                    'size' => [
                        'sm' => $this->resolveClass('components.select_remote.class.control.trigger.size.sm', 'h-8 px-3 text-xs'),
                        'md' => $this->resolveClass('components.select_remote.class.control.trigger.size.md', 'h-9 px-3.5 text-sm'),
                        'lg' => $this->resolveClass('components.select_remote.class.control.trigger.size.lg', 'h-10 px-4 text-sm'),
                    ],
                    'state' => [
                        'default' => $this->resolveClass('components.select_remote.class.control.trigger.state.default', 'border-border-default'),
                        'error' => $this->resolveClass('components.select_remote.class.control.trigger.state.error', 'border-danger'),
                    ],
                ],
                'search' => $this->resolveClass('components.select_remote.class.control.search', 'block w-full border border-border-default bg-bg-surface px-3.5 py-2.5 text-sm text-text-primary placeholder:text-text-muted focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus-ring rounded-md transition'),
                'panel' => $this->resolveClass('components.select_remote.class.control.panel', 'absolute z-30 mt-1 w-full rounded-md border border-border-default bg-bg-surface p-2 shadow-lg'),
                'optionsList' => $this->resolveClass('components.select_remote.class.control.options_list', 'mt-2 overflow-y-auto rounded-md border border-border-default bg-bg-surface-muted p-1'),
            ],
            'icon' => [
                'container' => $this->resolveClass('components.select_remote.class.icon.container', 'pointer-events-none absolute inset-y-0 right-3 flex items-center gap-1 text-text-muted'),
                'clearButton' => $this->resolveClass('components.select_remote.class.icon.clear_button', 'pointer-events-auto inline-flex h-6 w-6 items-center justify-center rounded-sm text-text-muted transition hover:text-text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus-ring'),
                'clearIcon' => $this->resolveClass('components.select_remote.class.icon.clear_icon', 'h-3.5 w-3.5'),
                'chevronContainer' => $this->resolveClass('components.select_remote.class.icon.chevron_container', 'inline-flex items-center'),
                'chevronIcon' => $this->resolveClass('components.select_remote.class.icon.chevron_icon', 'h-4 w-4 transition-transform'),
                'checkIcon' => $this->resolveClass('components.select_remote.class.icon.check_icon', 'h-4 w-4 text-brand'),
            ],
            'option' => [
                'button' => $this->resolveClass('components.select_remote.class.option.button', 'flex w-full items-center justify-between rounded-sm px-2 py-2 text-left text-sm text-text-primary transition'),
                'state' => [
                    'highlighted' => $this->resolveClass('components.select_remote.class.option.state.highlighted', 'bg-brand-soft text-text-primary'),
                    'default' => $this->resolveClass('components.select_remote.class.option.state.default', 'bg-bg-surface text-text-primary'),
                ],
            ],
            'stateMessage' => [
                'container' => $this->resolveClass('components.select_remote.class.state_message.container', 'px-2 py-2 text-xs text-text-muted'),
                'content' => $this->resolveClass('components.select_remote.class.state_message.content', 'flex items-center justify-between gap-2'),
                'retryButton' => $this->resolveClass('components.select_remote.class.state_message.retry_button', 'rounded-sm border border-border-default px-2 py-1 text-xs text-text-primary transition hover:bg-bg-surface'),
            ],
            'srOnly' => $this->resolveClass('components.select_remote.class.sr_only', 'sr-only'),
        ];
    }
}
