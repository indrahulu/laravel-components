@php
    $formId = "{$modalId}-filter-form";
    $onCloseScript = "window.dispatchEvent(new CustomEvent('table-filter:modal-closed', { detail: { id: '$modalId' } }));";
    $quickSearchEnabled = $hasQuickSearchControls;
    $quickSearchKey = (string) ($resolvedQuickSearch['key'] ?? 'q');
    $quickSearchPlaceholder = (string) ($resolvedQuickSearch['placeholder'] ?? 'Cari data...');
    $quickSearchAriaLabel = (string) ($resolvedQuickSearch['ariaLabel'] ?? 'Pencarian cepat');
    $quickSearchSubmitIcon = (string) ($resolvedQuickSearch['submitIcon'] ?? 'lucide-search');
    $quickSearchWidthClass = (string) ($resolvedQuickSearch['widthClass'] ?? 'w-full sm:w-72');
@endphp

@once
    <script src="{{ asset('vendor/laravel-components/js/asset-loader.js') }}" defer></script>
    <script src="{{ asset('vendor/laravel-components/js/table-filter.js') }}" defer></script>
@endonce

@if ($shouldRenderToolbar)
    <div {{ $attributes->class([data_get($classMap, 'toolbar')]) }}>
        @if ($quickSearchEnabled)
            <form method="GET" action="{{ request()->url() }}" class="{{ data_get($classMap, 'quick_search.form') }}">
                @foreach ($quickSearchHiddenInputs as $hiddenInput)
                    <input type="hidden" name="{{ $hiddenInput['name'] }}" value="{{ $hiddenInput['value'] }}">
                @endforeach

                <div class="{{ data_get($classMap, 'quick_search.field_wrap') }} {{ $quickSearchWidthClass }}">
                    <x-comp::input :id="$modalId . '-quick-search'" :name="$quickSearchKey" :value="$quickSearchValue ?? ''"
                        :placeholder="$quickSearchPlaceholder" :aria-label="$quickSearchAriaLabel" size="md"
                        input-class="min-w-0 rounded-sm pr-8" />

                    @if ($hasActiveQuickSearch)
                        <a href="{{ $quickSearchResetUrl }}" class="{{ data_get($classMap, 'quick_search.reset_link') }}"
                            aria-label="Hapus" title="Hapus">
                            <x-icon name="lucide-x" class="h-4 w-4" />
                        </a>
                    @endif
                </div>

                <x-comp::button type="submit" variant="secondary" :icon="$quickSearchSubmitIcon" :icon-only="true"
                    aria-label="Cari" tone="soft" title="Cari">Cari</x-comp::button>
            </form>
        @endif

        @if ($hasFilterControls)
            @php
                $saringIconOnly = !$hasActiveFilters;
                $saringLabel = $hasActiveFilters ? (string) $activeFilterCount : 'Saring';
            @endphp

            @if (filled($triggerSize))
                @if (filled($resolvedTriggerTone))
                    <x-comp::button type="button" :size="$triggerSize" :variant="$resolvedTriggerVariant"
                        :tone="$resolvedTriggerTone" :icon="$resolvedTriggerIcon" :icon-only="$saringIconOnly"
                        aria-label="Saring" title="Saring"
                        onclick="window.dispatchEvent(new CustomEvent('modal:open', { detail: { id: '{{ $modalId }}' } }))">
                        {{ $saringLabel }}
                    </x-comp::button>
                @else
                    <x-comp::button type="button" :size="$triggerSize" :variant="$resolvedTriggerVariant"
                        :icon="$resolvedTriggerIcon" :icon-only="$saringIconOnly" aria-label="Saring" title="Saring"
                        onclick="window.dispatchEvent(new CustomEvent('modal:open', { detail: { id: '{{ $modalId }}' } }))">
                        {{ $saringLabel }}
                    </x-comp::button>
                @endif
            @else
                @if (filled($resolvedTriggerTone))
                    <x-comp::button type="button" :variant="$resolvedTriggerVariant"
                        :tone="$resolvedTriggerTone" :icon="$resolvedTriggerIcon" :icon-only="$saringIconOnly"
                        aria-label="Saring" title="Saring"
                        onclick="window.dispatchEvent(new CustomEvent('modal:open', { detail: { id: '{{ $modalId }}' } }))">
                        {{ $saringLabel }}
                    </x-comp::button>
                @else
                    <x-comp::button type="button" :variant="$resolvedTriggerVariant" :icon="$resolvedTriggerIcon"
                        :icon-only="$saringIconOnly" aria-label="Saring" title="Saring"
                        onclick="window.dispatchEvent(new CustomEvent('modal:open', { detail: { id: '{{ $modalId }}' } }))">
                        {{ $saringLabel }}
                    </x-comp::button>
                @endif
            @endif
        @endif

        @if ($hasAnyActiveState)
            <x-comp::button type="button" variant="secondary" icon="lucide-rotate-ccw" :icon-only="true"
                aria-label="Reset" tone="soft" title="Reset" onclick="window.location.href='{{ $resetUrl }}'">
                Reset
            </x-comp::button>
        @endif

        @if ($hasFilterControls)
            @push('modals')
                <x-comp::modal :id="$modalId" :title="$title" :description="$description" size="sm"
                    :on-close="$onCloseScript">
                    <form id="{{ $formId }}" method="GET" action="{{ request()->url() }}" class="space-y-4"
                        x-data="window.createLaravelComponentsTableFilterForm
                            ? window.createLaravelComponentsTableFilterForm({
                                id: @js($modalId),
                                initialValues: @js($filterStateValues),
                                values: @js($filterStateValues),
                                dependentConfigs: @js($dependentFilterConfigs),
                                optionsByKey: @js($dependentInitialOptions),
                            })
                            : {
                                id: @js($modalId),
                                initialValues: @js($filterStateValues),
                                values: @js($filterStateValues),
                                dependentConfigs: @js($dependentFilterConfigs),
                                optionsByKey: @js($dependentInitialOptions),
                                loadingByKey: {},
                                errorByKey: {},
                                requestTokenByKey: {},
                                factoryName: 'createLaravelComponentsTableFilterForm',
                                assetPath: @js(asset('vendor/laravel-components/js/table-filter.js')),
                                init() {
                                    window.bootstrapLaravelComponentsFallback(this, {
                                        factoryName: this.factoryName,
                                        assetPath: this.assetPath,
                                        componentTag: 'x-comp::table-filter',
                                        factoryArgs: () => ({
                                            id: @js($modalId),
                                            initialValues: @js($filterStateValues),
                                            values: @js($filterStateValues),
                                            dependentConfigs: @js($dependentFilterConfigs),
                                            optionsByKey: @js($dependentInitialOptions),
                                        }),
                                        captureState: (instance) => ({
                                            values: instance.values ? JSON.parse(JSON.stringify(instance.values)) : {},
                                        }),
                                        restoreState: (instance, state) => {
                                            if (!state || typeof state !== 'object') {
                                                return;
                                            }

                                            instance.values = state.values ?? {};
                                        },
                                    });
                                },
                                onSelectChange() {},
                                resetDraftState() {},
                                dependentOptions() { return []; },
                                isDependentDisabled() { return false; },
                            }"
                        x-ref="filterForm"
                        x-on:table-filter:modal-closed.window="
                            if ($event.detail && $event.detail.id === id) {
                                resetDraftState();
                            }
                        ">
                        @foreach ($modalHiddenInputs as $hiddenInput)
                            <input type="hidden" name="{{ $hiddenInput['name'] }}"
                                value="{{ $hiddenInput['value'] }}">
                        @endforeach

                        @foreach ($normalizedFilters as $filter)
                            @php
                                $fieldId = "{$formId}-" . str_replace(['.', '[', ']'], '-', $filter['key']);
                                $changeEventName = "table-filter:change:{$filter['key']}";
                            @endphp

                            @if ($filter['controlType'] === 'input')
                                <x-comp::input :id="$fieldId" :name="$filter['key']" :label="$filter['label']"
                                    :type="$filter['inputType']" :value="$filter['value']" :placeholder="$filter['placeholder']"
                                    :hint="$filter['hint']" />
                            @elseif ($filter['controlType'] === 'select')
                                @if (filled($filter['dependsOn']))
                                    <div class="{{ data_get($classMap, 'dependent_select.wrapper') }}">
                                        <label for="{{ $fieldId }}" class="{{ data_get($classMap, 'dependent_select.label') }}">
                                            {{ $filter['label'] }}
                                        </label>

                                        <select id="{{ $fieldId }}" name="{{ $filter['key'] }}"
                                            x-model="values['{{ $filter['key'] }}']"
                                            x-on:change="onSelectChange('{{ $filter['key'] }}', $event.target.value); window.dispatchEvent(new CustomEvent('{{ $changeEventName }}', { detail: { value: $event.target.value } }))"
                                            x-bind:disabled="isDependentDisabled('{{ $filter['key'] }}')"
                                            class="{{ data_get($classMap, 'dependent_select.control') }}">
                                            @if (filled($filter['placeholder']))
                                                <option value="">{{ $filter['placeholder'] }}</option>
                                            @endif

                                            <template x-for="option in dependentOptions('{{ $filter['key'] }}')"
                                                :key="`${option.value}`">
                                                <option :value="option.value" x-text="option.label"></option>
                                            </template>
                                        </select>

                                        @if (filled($filter['hint']))
                                            <p class="{{ data_get($classMap, 'dependent_select.hint') }}">
                                                {{ $filter['hint'] }}
                                            </p>
                                        @endif

                                        <p class="{{ data_get($classMap, 'dependent_select.loading') }}" x-cloak
                                            x-show="loadingByKey['{{ $filter['key'] }}'] === true">
                                            Sedang memuat opsi...
                                        </p>
                                        <p class="{{ data_get($classMap, 'dependent_select.error') }}" x-cloak
                                            x-show="errorByKey['{{ $filter['key'] }}']"
                                            x-text="errorByKey['{{ $filter['key'] }}']"></p>
                                    </div>
                                @else
                                    <x-comp::select :id="$fieldId" :name="$filter['key']" :label="$filter['label']"
                                        :options="$filter['selectOptions']" :value="$filter['value']"
                                        :placeholder="$filter['placeholder']" :hint="$filter['hint']"
                                        :emit-event="$changeEventName"
                                        x-on:change="onSelectChange('{{ $filter['key'] }}', $event.target.value)" />
                                @endif
                            @elseif ($filter['controlType'] === 'checkbox')
                                <x-comp::checkbox :id="$fieldId" :name="$filter['key']" :label="$filter['label']"
                                    :value="$filter['checkboxValue']" :checked="$filter['checked']"
                                    :description="$filter['checkboxDescription']" />
                            @elseif ($filter['controlType'] === 'select-remote')
                                <x-comp::select-remote :id="$fieldId" :name="$filter['key']"
                                    :label="$filter['label']" :value="$filter['value']" :placeholder="$filter['placeholder']"
                                    :hint="$filter['hint']" :remote-url="$filter['remoteUrl']"
                                    :search-param="$filter['remoteSearchParam']" :http-method="$filter['remoteHttpMethod']"
                                    :min-chars="$filter['remoteMinChars']" :debounce-ms="$filter['remoteDebounceMs']"
                                    :max-results="$filter['remoteMaxResults']"
                                    :option-value-path="$filter['remoteOptionValuePath']"
                                    :option-label-path="$filter['remoteOptionLabelPath']"
                                    :response-data-path="$filter['remoteResponseDataPath']"
                                    :request-params="$filter['remoteRequestParams']"
                                    :cache-strategy="$filter['remoteCacheStrategy']"
                                    :no-results-for-term-text="$filter['remoteNoResultsForTermText']"
                                    :emit-event="$filter['remoteEmitEvent'] ?? $changeEventName"
                                    :listen-event="$filter['remoteListenEvent']"
                                    :parent-query-param="$filter['remoteParentQueryParam']"
                                    :parent-initial-value="$filter['remoteParentInitialValue']"
                                    :search-placeholder="$filter['remoteSearchPlaceholder']"
                                    :empty-search-text="$filter['remoteEmptySearchText']"
                                    :helper-no-parent="$filter['remoteHelperNoParent']"
                                    :clearable="$filter['remoteClearable']"
                                    :max-visible-options="$filter['remoteMaxVisibleOptions']"
                                    :size="$filter['remoteSize']"
                                    x-on:change="onSelectChange('{{ $filter['key'] }}', $event.target.value)" />
                            @endif
                        @endforeach

                        <div class="{{ data_get($classMap, 'actions') }}">
                            <x-comp::button type="submit" form="{{ $formId }}">
                                Terapkan
                            </x-comp::button>
                            <x-comp::button type="button" variant="secondary"
                                onclick="window.location.href='{{ $resetUrl }}'">
                                Reset
                            </x-comp::button>
                        </div>
                    </form>
                </x-comp::modal>
            @endpush
        @endif
    </div>
@endif
