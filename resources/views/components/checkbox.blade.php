@php
    $wrapperClass = $attributes->get('class');
    $inheritedLoadingTarget = $attributes->get('wire:target');
    $resolvedLoadingTarget = $loadingTarget ?? $inheritedLoadingTarget;
    $checkboxAttributes = $attributes->except(['class', 'wire:target']);
    $shouldSuppressErrorVisual = $suppressErrorWhenLoading && $resolvedHasError;

    $describedByIds = collect([
        filled($resolvedDescription) ? "{$resolvedId}-description" : null,
        $resolvedHasError ? "{$resolvedId}-error" : null,
    ])
        ->filter()
        ->implode(' ');

    $resolvedAriaLabel = $attributes->get('aria-label') ?? $resolvedAriaLabel;
@endphp

<div @class([data_get($classMap, 'wrapper'), $wrapperClass])>
    <label for="{{ $resolvedId }}"
        @class([
            data_get($classMap, 'label.container'),
            data_get($classMap, 'label.enabled') => ! $disabled,
            data_get($classMap, 'label.disabled') => $disabled,
        ])>
        <input id="{{ $resolvedId }}" name="{{ $name }}" type="checkbox" value="{{ $value }}"
            @checked($resolvedChecked) @required($required) @disabled($disabled)
            @if (filled($describedByIds)) aria-describedby="{{ $describedByIds }}" @endif
            @if ($resolvedHasError) aria-invalid="true" @endif
            @if (filled($resolvedAriaLabel)) aria-label="{{ $resolvedAriaLabel }}" @endif
            @if (filled($resolvedLoadingTarget)) wire:target="{{ $resolvedLoadingTarget }}" @endif
            {{ $checkboxAttributes }} class="{{ data_get($classMap, 'input.native') }}">

        <span
            @if ($shouldSuppressErrorVisual) wire:loading.class="{{ data_get($classMap, 'input.control.state.default') }}" wire:loading.class.remove="{{ data_get($classMap, 'input.control.state.error') }}" @endif
            @if ($shouldSuppressErrorVisual && filled($resolvedLoadingTarget)) wire:target="{{ $resolvedLoadingTarget }}" @endif
            class="{{ data_get($classMap, 'input.control.base') }} {{ $resolvedHasError ? data_get($classMap, 'input.control.state.error') : data_get($classMap, 'input.control.state.default') }}">
            <svg viewBox="0 0 20 20" fill="none" aria-hidden="true" class="{{ data_get($classMap, 'check_icon.svg') }}">
                <path d="M5 10.5L8.5 14L15 7.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" />
            </svg>
        </span>

        <span class="{{ data_get($classMap, 'label.text_wrap') }}">
            @if (filled($resolvedLabel))
                <span class="{{ data_get($classMap, 'label.text') }}">
                    {{ $resolvedLabel }}
                    @if ($required)
                        <span class="{{ data_get($classMap, 'label.required_mark') }}">*</span>
                    @endif
                </span>
            @endif

            @if (filled($resolvedDescription))
                <span id="{{ $resolvedId }}-description" class="{{ data_get($classMap, 'description') }}">
                    {{ $resolvedDescription }}
                </span>
            @endif
        </span>
    </label>

    @if ($resolvedHasError)
        <p id="{{ $resolvedId }}-error" class="{{ data_get($classMap, 'error') }}"
            @if ($shouldSuppressErrorVisual) wire:loading.remove @endif
            @if ($shouldSuppressErrorVisual && filled($resolvedLoadingTarget)) wire:target="{{ $resolvedLoadingTarget }}" @endif>
            {{ $resolvedErrorMessage }}
        </p>
    @endif
</div>

