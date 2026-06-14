@php
    $wrapperClass = $attributes->get('class');
    $resolvedWireKey = $attributes->get('wire:key');
    $hiddenInputAttributes = $attributes->except(['class', 'wire:key', 'id', 'aria-label', 'name']);
    $resolvedTriggerStateClass = $hasError
        ? data_get($classMap, 'control.trigger.state.error')
        : data_get($classMap, 'control.trigger.state.default');
@endphp

@once
    <script src="{{ asset('vendor/laravel-components/js/asset-loader.js') }}" defer></script>
    <script src="{{ asset('vendor/laravel-components/js/select-remote.js') }}" defer></script>
@endonce

<div @class([data_get($classMap, 'wrapper', 'space-y-1.5'), $wrapperClass])
    @if (filled($resolvedWireKey)) wire:key="{{ $resolvedWireKey }}" @endif
    x-data="window.createLaravelComponentsSelectRemote
        ? window.createLaravelComponentsSelectRemote(@js($componentConfig))
        : {
            isOpen: false,
            openedByUser: false,
            searchTerm: '',
            selectedValue: '',
            selectedOption: null,
            fetchedOptions: [],
            isLoading: false,
            hasSearched: false,
            hasError: false,
            highlightedIndex: -1,
            retryText: @js($retryText),
            emptySearchText: @js($emptySearchText ?? 'Tidak ada hasil'),
            factoryName: 'createLaravelComponentsSelectRemote',
            assetPath: @js(asset('vendor/laravel-components/js/select-remote.js')),
            init() {
                window.bootstrapLaravelComponentsFallback(this, {
                    factoryName: this.factoryName,
                    assetPath: this.assetPath,
                    componentTag: 'x-comp::select-remote',
                    factoryArgs: () => (@js($componentConfig)),
                });
            },
            closePanel() {
                this.isOpen = false;
            },
            isComponentDisabled() {
                return true;
            },
            currentDisplayText() {
                return @js($placeholder ?? 'Pilih opsi');
            },
            currentSelectedLabel() {
                return '';
            },
            canClear() {
                return false;
            },
            clearSelection() {},
            togglePanelByUser() {},
            moveHighlight() {},
            selectHighlighted() {},
            mergedOptions() {
                return [];
            },
            shouldShowStateMessage() {
                return false;
            },
            stateMessage() {
                return '';
            },
            selectOption() {},
            isSelected() {
                return false;
            },
            performSearch() {},
            handleModalClose() {},
        }"
    x-on:click.outside="closePanel()"
    x-on:modal:closed.window="handleModalClose($event)">
    @if (filled($label) && ! $labelHidden)
        <label for="{{ $selectId }}" class="{{ data_get($classMap, 'label') }}">
            <span>{{ $label }}</span>
            <span x-cloak x-show="isLoading">
                <x-comp::spinner size="sm" variant="muted" :inline="true" />
            </span>
            @if ($required)
                <span class="{{ data_get($classMap, 'requiredMark') }}">*</span>
            @endif
        </label>
    @endif

    <input type="hidden" id="{{ $selectId }}" x-ref="valueInput" name="{{ $name }}" x-bind:value="selectedValue"
        @required($required)
        x-bind:disabled="isComponentDisabled()"
        @if (filled($describedByIds)) aria-describedby="{{ $describedByIds }}" @endif
        @if ($hasError) aria-invalid="true" @endif
        @if (filled($resolvedAriaLabel)) aria-label="{{ $resolvedAriaLabel }}" @endif
        {{ $hiddenInputAttributes }}>

    <div class="{{ data_get($classMap, 'control.container') }}">
        <button type="button"
            @class([
                data_get($classMap, 'control.trigger.base'),
                $resolvedSelectTriggerSizeClasses,
                $resolvedTriggerStateClass,
            ])
            x-bind:disabled="isComponentDisabled()"
            aria-haspopup="listbox"
            x-bind:aria-expanded="isOpen.toString()"
            x-on:click="togglePanelByUser()"
            x-on:keydown.arrow-down.prevent="if (!isOpen) { togglePanelByUser(); } else { moveHighlight(1); }"
            x-on:keydown.arrow-up.prevent="if (!isOpen) { togglePanelByUser(); } else { moveHighlight(-1); }"
            x-on:keydown.enter.prevent="togglePanelByUser()"
            x-on:keydown.escape.prevent="closePanel()"
            @if (filled($describedByIds)) aria-describedby="{{ $describedByIds }}" @endif
            @if ($hasError) aria-invalid="true" @endif
            @if (filled($resolvedAriaLabel)) aria-label="{{ $resolvedAriaLabel }}" @endif>
            <span class="truncate"
                x-text="currentDisplayText()"
                x-bind:class="currentSelectedLabel() !== '' ? 'text-text-primary' : 'text-text-muted'"></span>
        </button>

        <div class="{{ data_get($classMap, 'icon.container') }}">
            <button type="button"
                class="{{ data_get($classMap, 'icon.clearButton') }}"
                x-show="canClear()"
                x-cloak
                x-on:click.stop="clearSelection(false)">
                <span class="{{ data_get($classMap, 'srOnly', 'sr-only') }}">Kosongkan pilihan</span>
                <x-icon name="lucide-x" class="{{ data_get($classMap, 'icon.clearIcon') }}" />
            </button>
            <span class="{{ data_get($classMap, 'icon.chevronContainer') }}">
                <x-icon name="lucide-chevron-down"
                    class="{{ data_get($classMap, 'icon.chevronIcon') }}"
                    x-bind:class="{ 'rotate-180': isOpen }" />
            </span>
        </div>

        <div x-show="isOpen" x-cloak x-transition.origin.top class="{{ data_get($classMap, 'control.panel') }}">
            <input id="{{ $selectId }}-search"
                x-ref="searchInput"
                type="text"
                placeholder="{{ $resolvedSearchPlaceholder }}"
                x-model="searchTerm"
                x-on:keydown.arrow-down.prevent="moveHighlight(1)"
                x-on:keydown.arrow-up.prevent="moveHighlight(-1)"
                x-on:keydown.enter.prevent="selectHighlighted()"
                x-on:keydown.escape.prevent="closePanel()"
                autocomplete="off"
                class="{{ data_get($classMap, 'control.search') }}" />

            <ul x-ref="optionsList" class="{{ data_get($classMap, 'control.optionsList') }}" role="listbox"
                style="max-height: {{ $optionListMaxHeight }};">
                <template x-if="shouldShowStateMessage()">
                    <li class="{{ data_get($classMap, 'stateMessage.container') }}">
                        <div class="{{ data_get($classMap, 'stateMessage.content') }}">
                            <span x-text="stateMessage()"></span>
                            <button type="button"
                                x-show="hasError"
                                x-on:click="performSearch()"
                                class="{{ data_get($classMap, 'stateMessage.retryButton') }}"
                                x-text="retryText"></button>
                        </div>
                    </li>
                </template>

                <template x-for="(option, index) in mergedOptions()" :key="`${option.value}-${index}`">
                    <li>
                        <button type="button"
                            class="{{ data_get($classMap, 'option.button') }}"
                            x-bind:class="{
                                '{{ data_get($classMap, 'option.state.highlighted') }}': highlightedIndex === index,
                                '{{ data_get($classMap, 'option.state.default') }}': highlightedIndex !== index
                            }"
                            x-on:mouseenter="highlightedIndex = index"
                            x-on:click="selectOption(option)"
                            x-bind:data-option-value="String(option.value)"
                            x-bind:data-option-index="String(index)"
                            role="option"
                            x-bind:aria-selected="isSelected(option.value).toString()">
                            <span class="truncate" x-text="option.label"></span>
                            <x-icon name="lucide-check" class="{{ data_get($classMap, 'icon.checkIcon') }}"
                                x-show="isSelected(option.value)" x-cloak />
                        </button>
                    </li>
                </template>
            </ul>
        </div>
    </div>

    @if (filled($hint))
        <p id="{{ $selectId }}-hint" class="{{ data_get($classMap, 'hint') }}">
            {{ $hint }}
        </p>
    @endif

    @if ($hasError)
        <p id="{{ $selectId }}-error" class="{{ data_get($classMap, 'error') }}">
            {{ $errorMessage }}
        </p>
    @endif
</div>
