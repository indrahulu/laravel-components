<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Arr;
use Illuminate\View\Component;
use Indrahulu\LaravelComponents\Concerns\ResolvesHttpConfig;
use Indrahulu\LaravelComponents\Concerns\ResolvesThemeClasses;

class TableFilter extends Component
{
    use ResolvesHttpConfig;
    use ResolvesThemeClasses;

    public string $modalId = 'table-filter-modal';

    public string $title = 'Saring Data';

    public ?string $description = null;

    public ?string $triggerSize = null;

    public array $normalizedFilters = [];

    public array $filterKeys = [];

    public int $activeFilterCount = 0;

    public bool $hasActiveFilters = false;

    public string $resolvedTriggerLabel = 'Saring';

    public string $resolvedTriggerVariant = 'secondary';

    public ?string $resolvedTriggerTone = null;

    public string $resolvedTriggerIcon = 'lucide-funnel';

    public string $resetUrl = '';

    public array $resolvedQuickSearch = [];

    public bool $hasActiveQuickSearch = false;

    public ?string $quickSearchValue = null;

    public string $quickSearchResetUrl = '';

    public bool $hasAnyActiveState = false;

    public bool $hasFilterControls = false;

    public bool $hasQuickSearchControls = false;

    public bool $shouldRenderToolbar = false;

    /**
     * @var array<string,string>
     */
    public array $filterStateValues = [];

    /**
     * @var array<string,mixed>
     */
    public array $dependentFilterConfigs = [];

    /**
     * @var array<string,array<int,array<string,string>>>
     */
    public array $dependentInitialOptions = [];

    /**
     * @var array<int,array{name:string,value:string}>
     */
    public array $quickSearchHiddenInputs = [];

    /**
     * @var array<int,array{name:string,value:string}>
     */
    public array $modalHiddenInputs = [];

    /**
     * @var array<string,mixed>
     */
    public array $classMap = [];

    public function __construct(
        public array $modal = [],
        public array $trigger = [],
        public array $quickSearch = [],
        public array $filters = [],
    ) {
        $this->modalId = $this->resolveString(Arr::get($this->modal, 'id')) ?? 'table-filter-modal';
        $this->title = $this->resolveString(Arr::get($this->modal, 'title')) ?? 'Saring Data';
        $this->description = $this->resolveString(Arr::get($this->modal, 'description'));
        $this->triggerSize = $this->resolveString(Arr::get($this->trigger, 'size'));

        $filterItems = Arr::get($this->filters, 'items');
        $resolvedFilterItems = is_array($filterItems) ? $filterItems : [];

        $this->normalizedFilters = $this->normalizeFilters($resolvedFilterItems);
        $this->filterKeys = collect($this->normalizedFilters)
            ->pluck('key')
            ->values()
            ->all();
        $this->hasFilterControls = count($this->normalizedFilters) > 0;
        $this->resolveFilterState();
        $this->resolveDependentState();

        $this->resolvedQuickSearch = $this->normalizeQuickSearch($this->quickSearch);
        $this->hasQuickSearchControls = $this->quickSearchEnabled();
        $this->resolveQuickSearchState();

        $this->resolveTriggerState();
        $this->resetUrl = $this->resolveResetUrl();
        $this->quickSearchResetUrl = $this->resolveQuickSearchResetUrl();
        $this->hasAnyActiveState = $this->hasActiveFilters || $this->hasActiveQuickSearch;
        $this->shouldRenderToolbar = $this->hasFilterControls || $this->hasQuickSearchControls;
        $this->quickSearchHiddenInputs = $this->resolveQuickSearchHiddenInputs();
        $this->modalHiddenInputs = $this->resolveModalHiddenInputs();
        $this->classMap = $this->resolveClassMap();
    }

    public function render(): View|Closure|string
    {
        return view('laravel-components::components.table-filter');
    }

    protected function normalizeFilters(array $filters): array
    {
        return collect($filters)
            ->filter(fn (mixed $filter): bool => is_array($filter))
            ->map(fn (array $filter): ?array => $this->normalizeFilter($filter))
            ->filter()
            ->values()
            ->all();
    }

    protected function normalizeFilter(array $filter): ?array
    {
        $key = $this->resolveString(Arr::get($filter, 'key'));
        $label = $this->resolveString(Arr::get($filter, 'label'));
        $controlType = $this->resolveControlType(Arr::get($filter, 'controlType'));
        $controlOptions = Arr::get($filter, 'controlOptions');
        $resolvedControlOptions = is_array($controlOptions) ? $controlOptions : [];

        if (! filled($key) || ! filled($label) || ! filled($controlType)) {
            return null;
        }

        $normalizedFilter = [
            'key' => $key,
            'label' => $label,
            'controlType' => $controlType,
            'value' => null,
            'isActive' => false,
            'inputType' => 'text',
            'placeholder' => $this->resolveString(Arr::get($resolvedControlOptions, 'placeholder')),
            'hint' => $this->resolveString(Arr::get($resolvedControlOptions, 'hint')),
            'selectOptions' => [],
            'dependsOn' => null,
            'dependencyMode' => 'preload',
            'dependsOnMap' => [],
            'dependsOnFallbackOptions' => [],
            'dependsOnAjaxUrl' => null,
            'dependsOnAjaxMethod' => 'GET',
            'dependsOnAjaxParentParam' => 'parent_value',
            'dependsOnAjaxExtraParams' => [],
            'remoteUrl' => null,
            'remoteSearchParam' => 'filter[search]',
            'remoteHttpMethod' => 'GET',
            'remoteMinChars' => 3,
            'remoteDebounceMs' => 300,
            'remoteMaxResults' => 20,
            'remoteOptionValuePath' => 'id',
            'remoteOptionLabelPath' => 'attributes.label',
            'remoteResponseDataPath' => 'data',
            'remoteRequestParams' => [],
            'remoteCacheStrategy' => 'memory',
            'remoteNoResultsForTermText' => null,
            'remoteEmitEvent' => null,
            'remoteListenEvent' => null,
            'remoteParentQueryParam' => null,
            'remoteParentInitialValue' => null,
            'remoteSearchPlaceholder' => null,
            'remoteEmptySearchText' => null,
            'remoteHelperNoParent' => null,
            'remoteClearable' => true,
            'remoteMaxVisibleOptions' => 5,
            'remoteSize' => 'md',
            'checkboxValue' => '1',
            'checkboxDescription' => $this->resolveString(Arr::get($resolvedControlOptions, 'description')),
            'checked' => false,
            'defaultValue' => Arr::get($resolvedControlOptions, 'default'),
        ];

        if ($controlType === 'input') {
            $inputType = $this->resolveString(Arr::get($resolvedControlOptions, 'type'));

            if (filled($inputType)) {
                $normalizedFilter['inputType'] = $inputType;
            }

            return $normalizedFilter;
        }

        if ($controlType === 'select') {
            $normalizedOptions = $this->normalizeSelectOptions(Arr::get($resolvedControlOptions, 'options'));
            $renderWhenEmptyOptions = (bool) Arr::get($resolvedControlOptions, 'renderWhenEmptyOptions', true);
            $dependsOn = $this->resolveString(Arr::get($resolvedControlOptions, 'dependsOn'));
            $dependencyMode = $this->resolveDependencyMode(Arr::get($resolvedControlOptions, 'dependencyMode'));
            $dependsOnMap = $this->normalizeSelectOptionsMap(Arr::get($resolvedControlOptions, 'dependsOnMap'));
            $dependsOnFallbackOptions = $this->normalizeSelectOptions(Arr::get($resolvedControlOptions, 'dependsOnFallbackOptions'));
            $dependsOnAjaxUrl = $this->resolveString(Arr::get($resolvedControlOptions, 'dependsOnAjaxUrl'));
            $dependsOnAjaxMethod = $this->resolveHttpMethod(Arr::get($resolvedControlOptions, 'dependsOnAjaxMethod'));
            $dependsOnAjaxParentParam = $this->resolveString(Arr::get($resolvedControlOptions, 'dependsOnAjaxParentParam')) ?? 'parent_value';
            $dependsOnAjaxExtraParams = $this->normalizeScalarMap(Arr::get($resolvedControlOptions, 'dependsOnAjaxExtraParams'));

            if ($normalizedOptions === [] && ! $renderWhenEmptyOptions) {
                return null;
            }

            if (! filled($normalizedFilter['placeholder'])) {
                $normalizedFilter['placeholder'] = "Semua {$label}";
            }

            $normalizedFilter['selectOptions'] = $normalizedOptions;
            $normalizedFilter['dependsOn'] = $dependsOn;
            $normalizedFilter['dependencyMode'] = $dependencyMode;
            $normalizedFilter['dependsOnMap'] = $dependsOnMap;
            $normalizedFilter['dependsOnFallbackOptions'] = $dependsOnFallbackOptions;
            $normalizedFilter['dependsOnAjaxUrl'] = $dependsOnAjaxUrl;
            $normalizedFilter['dependsOnAjaxMethod'] = $dependsOnAjaxMethod;
            $normalizedFilter['dependsOnAjaxParentParam'] = $dependsOnAjaxParentParam;
            $normalizedFilter['dependsOnAjaxExtraParams'] = $dependsOnAjaxExtraParams;

            if (filled($dependsOn) && $dependencyMode === 'ajax' && ! filled($dependsOnAjaxUrl)) {
                return null;
            }

            return $normalizedFilter;
        }

        if ($controlType === 'select-remote') {
            $remoteUrl = $this->resolveString(Arr::get($resolvedControlOptions, 'remoteUrl'));

            if (! filled($remoteUrl)) {
                return null;
            }

            if (! filled($normalizedFilter['placeholder'])) {
                $normalizedFilter['placeholder'] = "Semua {$label}";
            }

            $normalizedFilter['remoteUrl'] = $remoteUrl;
            $normalizedFilter['remoteSearchParam'] = $this->resolveString(Arr::get($resolvedControlOptions, 'searchParam')) ?? 'filter[search]';
            $normalizedFilter['remoteHttpMethod'] = $this->resolveHttpMethod(Arr::get($resolvedControlOptions, 'httpMethod'));
            $normalizedFilter['remoteMinChars'] = max(1, (int) Arr::get($resolvedControlOptions, 'minChars', 3));
            $normalizedFilter['remoteDebounceMs'] = max(100, (int) Arr::get($resolvedControlOptions, 'debounceMs', 300));
            $normalizedFilter['remoteMaxResults'] = max(1, (int) Arr::get($resolvedControlOptions, 'maxResults', 20));
            $normalizedFilter['remoteOptionValuePath'] = $this->resolveString(Arr::get($resolvedControlOptions, 'optionValuePath')) ?? 'id';
            $normalizedFilter['remoteOptionLabelPath'] = $this->resolveString(Arr::get($resolvedControlOptions, 'optionLabelPath')) ?? 'attributes.label';
            $normalizedFilter['remoteResponseDataPath'] = $this->resolveString(Arr::get($resolvedControlOptions, 'responseDataPath')) ?? 'data';
            $normalizedFilter['remoteRequestParams'] = $this->normalizeScalarMap(Arr::get($resolvedControlOptions, 'requestParams'));
            $normalizedFilter['remoteCacheStrategy'] = $this->resolveCacheStrategy(Arr::get($resolvedControlOptions, 'cacheStrategy'));
            $normalizedFilter['remoteNoResultsForTermText'] = $this->resolveString(Arr::get($resolvedControlOptions, 'noResultsForTermText'));
            $normalizedFilter['remoteEmitEvent'] = $this->resolveString(Arr::get($resolvedControlOptions, 'emitEvent'));
            $normalizedFilter['remoteListenEvent'] = $this->resolveString(Arr::get($resolvedControlOptions, 'listenEvent'));
            $normalizedFilter['remoteParentQueryParam'] = $this->resolveString(Arr::get($resolvedControlOptions, 'parentQueryParam'));
            $normalizedFilter['remoteParentInitialValue'] = $this->resolveString(Arr::get($resolvedControlOptions, 'parentInitialValue'));
            $normalizedFilter['remoteSearchPlaceholder'] = $this->resolveString(Arr::get($resolvedControlOptions, 'searchPlaceholder'));
            $normalizedFilter['remoteEmptySearchText'] = $this->resolveString(Arr::get($resolvedControlOptions, 'emptySearchText'));
            $normalizedFilter['remoteHelperNoParent'] = $this->resolveString(Arr::get($resolvedControlOptions, 'helperNoParent'));
            $normalizedFilter['remoteClearable'] = (bool) Arr::get($resolvedControlOptions, 'clearable', true);
            $normalizedFilter['remoteMaxVisibleOptions'] = max(1, (int) Arr::get($resolvedControlOptions, 'maxVisibleOptions', 5));
            $normalizedFilter['remoteSize'] = in_array(Arr::get($resolvedControlOptions, 'size'), ['sm', 'md', 'lg'], true)
                ? (string) Arr::get($resolvedControlOptions, 'size')
                : 'md';

            return $normalizedFilter;
        }

        $checkboxValue = $this->resolveString(Arr::get($resolvedControlOptions, 'value'));
        $normalizedFilter['checkboxValue'] = filled($checkboxValue) ? $checkboxValue : '1';

        return $normalizedFilter;
    }

    protected function normalizeSelectOptions(mixed $options): array
    {
        if (! is_array($options)) {
            return [];
        }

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
            ->filter(fn (array $option): bool => filled($option['value']) && filled($option['label']))
            ->values()
            ->all();
    }

    protected function normalizeSelectOptionsMap(mixed $map): array
    {
        if (! is_array($map)) {
            return [];
        }

        return collect($map)
            ->mapWithKeys(function (mixed $options, mixed $parentValue): array {
                return [
                    (string) $parentValue => $this->normalizeSelectOptions($options),
                ];
            })
            ->all();
    }

    protected function resolveFilterState(): void
    {
        $query = request()->query();
        $activeCount = 0;

        $this->normalizedFilters = collect($this->normalizedFilters)
            ->map(function (array $filter) use ($query, &$activeCount): array {
                $queryValue = Arr::get($query, $filter['key']);

                if ($filter['controlType'] === 'checkbox') {
                    $isActive = $this->resolveCheckboxActiveState($queryValue, $filter['checkboxValue']);
                    $filter['isActive'] = $isActive;
                    $filter['checked'] = $queryValue === null
                        ? (bool) ($filter['defaultValue'] ?? false)
                        : $isActive;
                    $filter['value'] = $filter['checkboxValue'];

                    if ($isActive) {
                        $activeCount++;
                    }

                    return $filter;
                }

                $queryText = $this->resolveString($queryValue);
                $isActive = filled($queryText);
                $filter['isActive'] = $isActive;
                $filter['value'] = $isActive
                    ? $queryText
                    : $this->resolveString($filter['defaultValue']);

                if ($isActive) {
                    $activeCount++;
                }

                return $filter;
            })
            ->values()
            ->all();

        $this->activeFilterCount = $activeCount;
        $this->hasActiveFilters = $this->activeFilterCount > 0;
    }

    protected function resolveTriggerState(): void
    {
        if (! $this->hasActiveFilters) {
            $this->resolvedTriggerLabel = 'Saring';
            $this->resolvedTriggerVariant = 'secondary';
            $this->resolvedTriggerTone = 'soft';
            $this->resolvedTriggerIcon = 'lucide-funnel';

            return;
        }

        $this->resolvedTriggerLabel = "Saring ({$this->activeFilterCount})";
        $this->resolvedTriggerVariant = 'primary';
        $this->resolvedTriggerTone = 'soft';
        $this->resolvedTriggerIcon = 'lucide-sparkles';
    }

    protected function resolveDependentState(): void
    {
        $this->filterStateValues = collect($this->normalizedFilters)
            ->mapWithKeys(function (array $filter): array {
                if ($filter['controlType'] === 'checkbox') {
                    $value = $filter['checked'] ?? false ? (string) ($filter['checkboxValue'] ?? '1') : '';

                    return [$filter['key'] => $value];
                }

                return [$filter['key'] => (string) ($filter['value'] ?? '')];
            })
            ->all();

        $this->dependentFilterConfigs = collect($this->normalizedFilters)
            ->filter(fn (array $filter): bool => $filter['controlType'] === 'select' && filled($filter['dependsOn']))
            ->mapWithKeys(function (array $filter): array {
                return [
                    $filter['key'] => [
                        'dependsOn' => (string) $filter['dependsOn'],
                        'mode' => $filter['dependencyMode'] === 'ajax' ? 'ajax' : 'preload',
                        'preloadMap' => is_array($filter['dependsOnMap']) ? $filter['dependsOnMap'] : [],
                        'fallbackOptions' => is_array($filter['dependsOnFallbackOptions'])
                            ? $filter['dependsOnFallbackOptions']
                            : [],
                        'ajaxUrl' => $filter['dependsOnAjaxUrl'],
                        'ajaxMethod' => $filter['dependsOnAjaxMethod'] ?? 'GET',
                        'ajaxParentParam' => $filter['dependsOnAjaxParentParam'] ?? 'parent_value',
                        'ajaxExtraParams' => is_array($filter['dependsOnAjaxExtraParams'])
                            ? $filter['dependsOnAjaxExtraParams']
                            : [],
                    ],
                ];
            })
            ->all();

        $this->dependentInitialOptions = collect($this->dependentFilterConfigs)
            ->mapWithKeys(function (array $config, string $filterKey): array {
                if ($config['mode'] === 'ajax') {
                    return [$filterKey => []];
                }

                $parentKey = $config['dependsOn'];
                $parentValue = (string) ($this->filterStateValues[$parentKey] ?? '');
                $preloadMap = is_array($config['preloadMap']) ? $config['preloadMap'] : [];
                $fallbackOptions = is_array($config['fallbackOptions']) ? $config['fallbackOptions'] : [];

                if ($parentValue === '') {
                    return [$filterKey => $fallbackOptions];
                }

                return [$filterKey => $preloadMap[$parentValue] ?? $fallbackOptions];
            })
            ->all();
    }

    protected function resolveResetUrl(): string
    {
        $keysToRemove = array_merge($this->filterKeys, ['page']);
        $quickSearchKey = $this->quickSearchKey();

        if (filled($quickSearchKey)) {
            $keysToRemove[] = $quickSearchKey;
        }

        $remainingQuery = Arr::except(request()->query(), $keysToRemove);
        $queryString = http_build_query($remainingQuery);

        if ($queryString === '') {
            return request()->url();
        }

        return request()->url().'?'.$queryString;
    }

    protected function resolveQuickSearchResetUrl(): string
    {
        $quickSearchKey = $this->quickSearchKey();

        if (! filled($quickSearchKey)) {
            return request()->fullUrl();
        }

        $remainingQuery = Arr::except(request()->query(), [$quickSearchKey, 'page']);
        $queryString = http_build_query($remainingQuery);

        if ($queryString === '') {
            return request()->url();
        }

        return request()->url().'?'.$queryString;
    }

    /**
     * @return array<int,array{name:string,value:string}>
     */
    protected function resolveQuickSearchHiddenInputs(): array
    {
        $quickSearchKey = $this->quickSearchKey();
        $skipKeys = array_filter([$quickSearchKey, 'page']);

        return $this->flattenQueryToInputs(request()->query(), $skipKeys);
    }

    /**
     * @return array<int,array{name:string,value:string}>
     */
    protected function resolveModalHiddenInputs(): array
    {
        $skipKeys = [...$this->filterKeys, 'page'];

        return $this->flattenQueryToInputs(request()->query(), $skipKeys);
    }

    /**
     * @param  array<string,mixed>  $query
     * @param  array<int,string>  $skipRootKeys
     * @return array<int,array{name:string,value:string}>
     */
    protected function flattenQueryToInputs(array $query, array $skipRootKeys = []): array
    {
        $inputs = [];
        $skipLookup = array_fill_keys($skipRootKeys, true);

        foreach ($query as $key => $value) {
            $rootKey = (string) $key;

            if (isset($skipLookup[$rootKey])) {
                continue;
            }

            $this->appendInputValues($inputs, $rootKey, $value);
        }

        return $inputs;
    }

    /**
     * @param  array<int,array{name:string,value:string}>  $inputs
     */
    protected function appendInputValues(array &$inputs, string $name, mixed $value): void
    {
        if (is_array($value)) {
            foreach ($value as $key => $nestedValue) {
                $nestedName = is_int($key)
                    ? "{$name}[{$key}]"
                    : "{$name}[{$key}]";
                $this->appendInputValues($inputs, $nestedName, $nestedValue);
            }

            return;
        }

        if (! is_scalar($value) && $value !== null) {
            return;
        }

        $inputs[] = [
            'name' => $name,
            'value' => $this->resolveHiddenInputValue($value),
        ];
    }

    protected function resolveHiddenInputValue(mixed $value): string
    {
        if ($value === null) {
            return '';
        }

        if (is_bool($value)) {
            return $value ? '1' : '0';
        }

        return (string) $value;
    }

    protected function resolveCheckboxActiveState(mixed $value, string $expectedValue): bool
    {
        if (is_array($value)) {
            return collect($value)
                ->contains(fn (mixed $item): bool => $this->resolveCheckboxActiveState($item, $expectedValue));
        }

        if (is_bool($value)) {
            return $value;
        }

        if ($value === null) {
            return false;
        }

        $normalized = strtolower(trim((string) $value));

        if ($normalized === '') {
            return false;
        }

        if ($normalized === strtolower($expectedValue)) {
            return true;
        }

        return in_array($normalized, ['1', 'true', 'on', 'yes'], true);
    }

    protected function resolveControlType(mixed $value): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        $resolved = trim($value);

        if (! in_array($resolved, ['input', 'select', 'select-remote', 'checkbox'], true)) {
            return null;
        }

        return $resolved;
    }

    protected function resolveDependencyMode(mixed $value): string
    {
        if (! is_string($value)) {
            return 'preload';
        }

        $resolved = strtolower(trim($value));

        return in_array($resolved, ['preload', 'ajax'], true) ? $resolved : 'preload';
    }

    protected function resolveCacheStrategy(mixed $value): string
    {
        if (! is_string($value)) {
            return 'memory';
        }

        $resolved = strtolower(trim($value));

        return in_array($resolved, ['memory', 'none'], true) ? $resolved : 'memory';
    }

    protected function resolveString(mixed $value): ?string
    {
        if (! is_string($value) && ! is_numeric($value)) {
            return null;
        }

        $resolved = trim((string) $value);

        if (! filled($resolved)) {
            return null;
        }

        return $resolved;
    }

    protected function normalizeQuickSearch(array $config): array
    {
        $key = $this->resolveString(Arr::get($config, 'key')) ?? 'q';
        $width = $this->resolveQuickSearchWidth(Arr::get($config, 'width'));

        return [
            'enabled' => (bool) Arr::get($config, 'enabled', false),
            'key' => $key,
            'placeholder' => $this->resolveString(Arr::get($config, 'placeholder')) ?? 'Cari data...',
            'ariaLabel' => $this->resolveString(Arr::get($config, 'ariaLabel')) ?? 'Pencarian cepat',
            'submitIcon' => $this->resolveString(Arr::get($config, 'submitIcon')) ?? 'lucide-search',
            'width' => $width,
            'widthClass' => $this->resolveQuickSearchWidthClass($width),
        ];
    }

    protected function resolveQuickSearchWidth(mixed $value): string
    {
        if (! is_string($value)) {
            return 'md';
        }

        $resolved = strtolower(trim($value));

        return in_array($resolved, ['sm', 'md', 'lg', 'xl', 'full'], true)
            ? $resolved
            : 'md';
    }

    protected function resolveQuickSearchWidthClass(string $width): string
    {
        return match ($width) {
            'sm' => 'w-full sm:w-52',
            'md' => 'w-full sm:w-72',
            'lg' => 'w-full sm:w-96',
            'xl' => 'w-full sm:w-[28rem]',
            'full' => 'w-full',
            default => 'w-full sm:w-72',
        };
    }

    protected function resolveQuickSearchState(): void
    {
        if (! $this->quickSearchEnabled()) {
            $this->hasActiveQuickSearch = false;
            $this->quickSearchValue = null;

            return;
        }

        $resolvedValue = $this->resolveString(request()->query($this->quickSearchKey()));
        $this->quickSearchValue = $resolvedValue;
        $this->hasActiveQuickSearch = filled($resolvedValue);
    }

    protected function quickSearchEnabled(): bool
    {
        return (bool) Arr::get($this->resolvedQuickSearch, 'enabled', false);
    }

    protected function quickSearchKey(): ?string
    {
        return $this->quickSearchEnabled()
            ? $this->resolveString(Arr::get($this->resolvedQuickSearch, 'key'))
            : null;
    }

    /**
     * @return array<string,mixed>
     */
    protected function resolveClassMap(): array
    {
        return [
            'toolbar' => $this->resolveClass('components.table_filter.class.toolbar', 'flex flex-wrap items-center gap-2'),
            'quick_search' => [
                'form' => $this->resolveClass('components.table_filter.class.quick_search.form', 'flex flex-1 items-center gap-2 sm:flex-none'),
                'field_wrap' => $this->resolveClass('components.table_filter.class.quick_search.field_wrap', 'relative min-w-0'),
                'reset_link' => $this->resolveClass('components.table_filter.class.quick_search.reset_link', 'absolute right-2 top-1/2 -translate-y-1/2 text-text-muted transition hover:text-text-primary'),
            ],
            'dependent_select' => [
                'wrapper' => $this->resolveClass('components.table_filter.class.dependent_select.wrapper', 'space-y-1.5'),
                'label' => $this->resolveClass('components.table_filter.class.dependent_select.label', 'block text-sm font-normal text-text-primary'),
                'control' => $this->resolveClass('components.table_filter.class.dependent_select.control', 'block w-full appearance-none rounded-md border border-border-default bg-bg-surface px-3.5 py-2.5 pr-10 text-sm text-text-primary transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus-ring disabled:cursor-not-allowed disabled:opacity-70'),
                'hint' => $this->resolveClass('components.table_filter.class.dependent_select.hint', 'text-xs text-text-muted'),
                'loading' => $this->resolveClass('components.table_filter.class.dependent_select.loading', 'text-xs text-text-muted'),
                'error' => $this->resolveClass('components.table_filter.class.dependent_select.error', 'text-xs font-medium text-danger'),
            ],
            'actions' => $this->resolveClass('components.table_filter.class.actions', 'flex flex-wrap items-center gap-2 pt-4'),
        ];
    }
}
