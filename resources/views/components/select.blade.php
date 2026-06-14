@php
    $wrapperClass = $attributes->get('class');
    $controlLoadingTarget = $attributes->get('wire:target');
    $selectAttributes = $attributes->except(['class', 'wire:target']);
    $shouldSuppressErrorVisual = $suppressErrorWhenLoading && $hasError;
    $placeholderText = (string) ($placeholder ?? '');

    $resolvedSelectSizeClasses = data_get($classMap, "control.size.{$resolvedSize}", data_get($classMap, 'control.size.md', ''));
    $resolvedControlStateClass = $hasError
        ? data_get($classMap, 'control.state.error')
        : data_get($classMap, 'control.state.default');
    $selectCascadeConfig = [
        'initialOptions' => $resolvedOptions,
        'dynamicOptions' => $resolvedOptions,
        'selectedValue' => $resolvedSelectedValue,
        'emitEventName' => $resolvedEmitEvent,
        'listenEventName' => $resolvedListenEvent,
        'ajaxUrl' => $resolvedAjaxUrl,
        'ajaxParam' => $resolvedAjaxParam,
        'ajaxMethod' => $resolvedAjaxMethod,
        'ajaxDataKey' => $resolvedAjaxDataKey,
        'staticDisabled' => $resolvedStaticDisabled,
        'placeholderText' => $placeholderText,
        'debugEnabled' => $ajaxCascadeDebugEnabled,
    ];
@endphp

@once
    <script src="{{ asset('vendor/laravel-components/js/asset-loader.js') }}" defer></script>
    <script src="{{ asset('vendor/laravel-components/js/select-cascade.js') }}" defer></script>
@endonce

<div @class([data_get($classMap, 'wrapper', 'space-y-1.5'), $wrapperClass])
    x-data="window.createLaravelComponentsSelectCascade
        ? window.createLaravelComponentsSelectCascade(@js($selectCascadeConfig))
        : {
            selectedValue: '',
            isLoading: false,
            factoryName: 'createLaravelComponentsSelectCascade',
            assetPath: @js(asset('vendor/laravel-components/js/select-cascade.js')),
            init() {
                window.bootstrapLaravelComponentsFallback(this, {
                    factoryName: this.factoryName,
                    assetPath: this.assetPath,
                    componentTag: 'x-comp::select',
                    factoryArgs: () => (@js($selectCascadeConfig)),
                });
            },
            isSelectDisabled() {
                return true;
            },
        }">
    @if (filled($label) && ! $labelHidden)
        <label for="{{ $selectId }}" class="{{ data_get($classMap, 'label') }}">
            <span>{{ $label }}</span>

            @if ($resolvedAjaxConsumer)
                <span x-cloak x-show="isLoading">
                    <x-comp::spinner size="sm" variant="muted" :inline="true" />
                </span>
            @elseif (filled($resolvedSpinnerLoadingTarget))
                <span wire:loading.inline-flex wire:target="{{ $resolvedSpinnerLoadingTarget }}">
                    <x-comp::spinner size="sm" variant="muted" :inline="true" />
                </span>
            @endif

            @if ($required)
                <span class="{{ data_get($classMap, 'requiredMark') }}">*</span>
            @endif
        </label>
    @endif

    <div class="{{ data_get($classMap, 'control.container') }}">
        <select id="{{ $selectId }}" x-ref="select" name="{{ $name }}" @required($required) @disabled($disabled)
            @if ($resolvedAjaxConsumer) x-bind:disabled="isSelectDisabled()" x-bind:value="selectedValue" @endif
            @if (filled($describedByIds)) aria-describedby="{{ $describedByIds }}" @endif
            @if ($hasError) aria-invalid="true" @endif
            @if (filled($resolvedAriaLabel)) aria-label="{{ $resolvedAriaLabel }}" @endif
            @if (filled($controlLoadingTarget)) wire:target="{{ $controlLoadingTarget }}" @endif
            @if ($shouldSuppressErrorVisual) wire:loading.class="{{ data_get($classMap, 'control.state.default') }}" wire:loading.class.remove="{{ data_get($classMap, 'control.state.error') }}" @endif
            {{ $selectAttributes }}
            @class([
                data_get($classMap, 'control.base'),
                $resolvedSelectSizeClasses,
                'pr-10',
                $resolvedControlStateClass,
                data_get($classMap, 'control.state.disabled'),
                $selectClass,
            ])>
            @if (filled($placeholder))
                <option value="">{{ $placeholder }}</option>
            @endif

            @if (! $resolvedAjaxConsumer)
                @foreach ($resolvedOptions as $option)
                    <option value="{{ $option['value'] }}" @selected((string) $resolvedSelectedValue === (string) $option['value'])>
                        {{ $option['label'] }}
                    </option>
                @endforeach
            @endif
        </select>

        <span class="{{ data_get($classMap, 'icon.container') }}" aria-hidden="true">
            <x-icon name="lucide-chevron-down"
                @class([
                    data_get($classMap, 'icon.default'),
                    $iconClass,
                ]) />
        </span>
    </div>

    @if (filled($hint))
        <p id="{{ $selectId }}-hint" class="{{ data_get($classMap, 'hint') }}">
            {{ $hint }}
        </p>
    @endif

    @if ($hasError)
        <p id="{{ $selectId }}-error" class="{{ data_get($classMap, 'error') }}"
            @if ($shouldSuppressErrorVisual) wire:loading.remove @endif
            @if ($shouldSuppressErrorVisual && filled($controlLoadingTarget)) wire:target="{{ $controlLoadingTarget }}" @endif>
            {{ $errorMessage }}
        </p>
    @endif
</div>
