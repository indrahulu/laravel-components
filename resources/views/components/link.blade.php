@php
    $slotText = trim((string) preg_replace('/\s+/', ' ', strip_tags((string) $slot)));
    $resolvedTitle = $attributes->get('title') ?? ($resolvedIconOnly ? ($slotText !== '' ? $slotText : null) : null);
    $resolvedAriaLabel = $attributes->get('aria-label');

    if ($resolvedAriaLabel === null && $resolvedIconOnly) {
        $resolvedAriaLabel = $ariaLabel ?? ($slotText !== '' ? $slotText : 'Link');
    } elseif ($resolvedAriaLabel === null) {
        $resolvedAriaLabel = $ariaLabel;
    }

    $resolvedVariantClass = data_get(
        $classMap,
        "variant.{$resolvedVariant}.{$resolvedTone}",
        data_get($classMap, 'variant.primary.soft')
    );
    $resolvedUnderlineClass = data_get($classMap, "underline.{$resolvedUnderline}", data_get($classMap, 'underline.hover'));
    $resolvedUnderlineStyleClass = data_get(
        $classMap,
        "underline_style.{$resolvedUnderlineStyle}",
        data_get($classMap, 'underline_style.solid')
    );
    $resolvedUnderlineOffsetClass = data_get(
        $classMap,
        "underline_offset.{$resolvedUnderlineOffset}",
        data_get($classMap, 'underline_offset.sm')
    );

    $forwardedAttributes = $attributes->except(['href', 'target', 'rel', 'download', 'title', 'aria-label']);
@endphp

<a href="{{ $resolvedUrl }}"
    @if (filled($resolvedTarget)) target="{{ $resolvedTarget }}" @endif
    @if (filled($resolvedRel)) rel="{{ $resolvedRel }}" @endif
    @if ($resolvedDownload === true)
        download
    @elseif (is_string($resolvedDownload) && $resolvedDownload !== '')
        download="{{ $resolvedDownload }}"
    @endif
    @if ($disabled)
        aria-disabled="true"
        tabindex="-1"
    @endif
    @if (filled($resolvedTitle))
        title="{{ $resolvedTitle }}"
    @endif
    @if (filled($resolvedAriaLabel))
        aria-label="{{ $resolvedAriaLabel }}"
    @endif
    {{ $forwardedAttributes->class([
        data_get($classMap, 'base'),
        $disabled ? data_get($classMap, 'interaction.disabled') : data_get($classMap, 'interaction.enabled'),
        $resolvedIconOnly ? data_get($classMap, 'icon_only.enabled') : data_get($classMap, 'icon_only.disabled'),
        $resolvedVariantClass,
        $resolvedUnderlineClass,
        $resolvedUnderlineStyleClass,
        $resolvedUnderlineOffsetClass,
    ]) }}>
    @if (filled($resolvedIcon) && ($resolvedIconPosition === 'leading' || $resolvedIconOnly))
        <x-icon :name="$resolvedIcon" class="{{ data_get($classMap, 'icon.default') }}" />
    @endif

    @unless ($resolvedIconOnly)
        <span>{{ $slot }}</span>
    @endunless

    @if (filled($resolvedIcon) && $resolvedIconPosition === 'trailing' && ! $resolvedIconOnly)
        <x-icon :name="$resolvedIcon" class="{{ data_get($classMap, 'icon.default') }}" />
    @endif
</a>
