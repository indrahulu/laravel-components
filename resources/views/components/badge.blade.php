@php
    $resolvedVariantToneClass = data_get(
        $classMap,
        "variant.{$resolvedVariant}.{$resolvedTone}",
        data_get($classMap, 'variant.primary.soft')
    );
    $resolvedSizeClass = data_get($classMap, "size.{$resolvedSize}", data_get($classMap, 'size.md'));
    $resolvedIconSizeClass = data_get($classMap, "icon.{$resolvedSize}", data_get($classMap, 'icon.md'));
    $resolvedDotSizeClass = data_get($classMap, "dot.{$resolvedSize}", data_get($classMap, 'dot.md'));
@endphp

<span {{ $attributes->class([
    data_get($classMap, 'base'),
    $resolvedVariantToneClass,
    $resolvedSizeClass,
]) }}>
    @if ($dot)
        <span class="{{ $resolvedDotSizeClass }}" aria-hidden="true"></span>
    @endif

    @if (filled($resolvedIcon))
        <x-icon :name="$resolvedIcon" class="{{ $resolvedIconSizeClass }}" />
    @endif

    <span>{{ $slot }}</span>
</span>
