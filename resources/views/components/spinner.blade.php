@php
    $containerClass = $inline
        ? data_get($classMap, 'container.inline')
        : data_get($classMap, 'container.default');
    $spinnerSizeClass = data_get($classMap, "spinner.size.{$resolvedSize}");
    $spinnerVariantClass = data_get($classMap, "spinner.variant.{$resolvedVariant}");
    $labelVariantClass = data_get($classMap, "label.variant.{$resolvedVariant}");
@endphp

<span {{ $attributes->class([$containerClass]) }} role="status">
    <span @class([
        data_get($classMap, 'spinner.base'),
        $spinnerSizeClass,
        $spinnerVariantClass,
        $spinnerClass,
    ]) aria-hidden="true"></span>

    @if (filled($label))
        <span @class([
            data_get($classMap, 'label.base'),
            $labelVariantClass,
            $labelClass,
        ])>{{ $label }}</span>
    @else
        <span class="{{ data_get($classMap, 'srOnly', 'sr-only') }}">Loading...</span>
    @endif
</span>
