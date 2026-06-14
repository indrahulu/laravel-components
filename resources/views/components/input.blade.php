@php
    $wrapperClass = $attributes->get('class');
    $inheritedLoadingTarget = $attributes->get('wire:target');
    $resolvedLoadingTarget = filled($loadingTarget)
        ? $loadingTarget
        : (is_string($inheritedLoadingTarget) && filled(trim($inheritedLoadingTarget)) ? trim($inheritedLoadingTarget) : null);
    $inputAttributes = $attributes->except(['class', 'wire:target']);
    $shouldSuppressErrorVisual = $suppressErrorWhenLoading && $hasError;

    $sizeClass = data_get($classMap, "input.size.{$resolvedSize}", data_get($classMap, 'input.size.md', ''));
    $stateClass = $hasError
        ? data_get($classMap, 'input.state.error', '')
        : data_get($classMap, 'input.state.default', '');
@endphp

<div @class([data_get($classMap, 'wrapper', 'space-y-1.5'), $wrapperClass])>
    @if (filled($label))
        <label for="{{ $inputId }}" class="{{ data_get($classMap, 'label') }}">
            {{ $label }}
            @if ($required)
                <span class="{{ data_get($classMap, 'requiredMark') }}">*</span>
            @endif
        </label>
    @endif

    <input id="{{ $inputId }}" name="{{ $name }}" type="{{ $type }}" value="{{ $resolvedValue }}"
        placeholder="{{ $placeholder }}" @required($required) @disabled($disabled) @readonly($readonly)
        @if (filled($describedByIds)) aria-describedby="{{ $describedByIds }}" @endif
        @if ($hasError) aria-invalid="true" @endif
        @if (filled($resolvedAriaLabel)) aria-label="{{ $resolvedAriaLabel }}" @endif
        @if (filled($resolvedLoadingTarget)) wire:target="{{ $resolvedLoadingTarget }}" @endif
        @if ($shouldSuppressErrorVisual) wire:loading.class="{{ data_get($classMap, 'input.state.default') }}" wire:loading.class.remove="{{ data_get($classMap, 'input.state.error') }}" @endif
        {{ $inputAttributes }}
        @class([
            data_get($classMap, 'input.base'),
            $sizeClass,
            $stateClass,
            data_get($classMap, 'input.state.disabled'),
            $inputClass,
        ])>

    @if (filled($hint))
        <p id="{{ $inputId }}-hint" class="{{ data_get($classMap, 'hint') }}">
            {{ $hint }}
        </p>
    @endif

    @if ($hasError)
        <p id="{{ $inputId }}-error" class="{{ data_get($classMap, 'error') }}"
            @if ($shouldSuppressErrorVisual) wire:loading.remove @endif
            @if ($shouldSuppressErrorVisual && filled($resolvedLoadingTarget)) wire:target="{{ $resolvedLoadingTarget }}" @endif>
            {{ $errorMessage }}
        </p>
    @endif
</div>
