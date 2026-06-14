@php
    $slotText = trim((string) preg_replace('/\s+/', ' ', strip_tags((string) $slot)));
    $resolvedVariantClass = data_get(
        $classMap,
        "variant.{$resolvedVariant}.{$resolvedTone}",
        data_get($classMap, 'variant.primary.strong')
    );
    $resolvedSizeClass = $resolvedIconOnly
        ? data_get($classMap, "size.icon_only.{$resolvedSize}", data_get($classMap, 'size.icon_only.md'))
        : data_get($classMap, "size.base.{$resolvedSize}", data_get($classMap, 'size.base.md'));
    $resolvedStateClass = $resolvedIsDisabled
        ? data_get($classMap, 'state.disabled')
        : data_get($classMap, 'state.enabled');
    $resolvedWidthClass = $fullWidth ? data_get($classMap, 'state.full_width') : null;

    $resolvedTitle = $attributes->get('title') ?? ($resolvedIconOnly ? ($slotText !== '' ? $slotText : null) : null);
    $resolvedAriaLabel = $attributes->get('aria-label');
    if ($resolvedAriaLabel === null && $resolvedIconOnly) {
        $resolvedAriaLabel = $ariaLabel ?? ($slotText !== '' ? $slotText : 'Button');
    } elseif ($resolvedAriaLabel === null) {
        $resolvedAriaLabel = $ariaLabel;
    }

    $forwardedAttributes = $attributes->except(['class', 'title', 'aria-label', 'type', 'href', 'target', 'rel', 'download']);
@endphp

@if ($resolvedIsLinkMode)
    <a href="{{ $resolvedUrl }}"
        @if (filled($resolvedTarget)) target="{{ $resolvedTarget }}" @endif
        @if (filled($resolvedRel)) rel="{{ $resolvedRel }}" @endif
        @if ($resolvedDownload === true)
            download
        @elseif (is_string($resolvedDownload) && $resolvedDownload !== '')
            download="{{ $resolvedDownload }}"
        @endif
        @if ($resolvedIsDisabled) aria-disabled="true" tabindex="-1" @endif
        @if ($loading) aria-busy="true" @endif
        @if (filled($resolvedTitle)) title="{{ $resolvedTitle }}" @endif
        @if (filled($resolvedAriaLabel)) aria-label="{{ $resolvedAriaLabel }}" @endif
        {{ $forwardedAttributes->class([
            data_get($classMap, 'base'),
            $resolvedVariantClass,
            $resolvedSizeClass,
            $resolvedStateClass,
            $resolvedWidthClass,
        ]) }}>
        @if ($loading)
            <x-icon name="lucide-loader-circle" class="{{ data_get($classMap, 'icon.loading') }}" />
        @elseif (filled($resolvedIcon) && ($resolvedIconPosition === 'leading' || $resolvedIconOnly))
            <x-icon :name="$resolvedIcon" class="{{ data_get($classMap, 'icon.default') }}" />
        @endif

        @unless ($resolvedIconOnly)
            <span>{{ $slot }}</span>
        @endunless

        @if (! $loading && filled($resolvedIcon) && $resolvedIconPosition === 'trailing' && ! $resolvedIconOnly)
            <x-icon :name="$resolvedIcon" class="{{ data_get($classMap, 'icon.default') }}" />
        @endif
    </a>
@else
    <button type="{{ $resolvedType }}" @disabled($resolvedIsDisabled)
        @if ($loading) aria-busy="true" @endif
        @if (filled($resolvedTitle)) title="{{ $resolvedTitle }}" @endif
        @if (filled($resolvedAriaLabel)) aria-label="{{ $resolvedAriaLabel }}" @endif
        {{ $forwardedAttributes->class([
            data_get($classMap, 'base'),
            $resolvedVariantClass,
            $resolvedSizeClass,
            $resolvedStateClass,
            $resolvedWidthClass,
        ]) }}>
        @if ($loading)
            <x-icon name="lucide-loader-circle" class="{{ data_get($classMap, 'icon.loading') }}" />
        @elseif (filled($resolvedIcon) && ($resolvedIconPosition === 'leading' || $resolvedIconOnly))
            <x-icon :name="$resolvedIcon" class="{{ data_get($classMap, 'icon.default') }}" />
        @endif

        @unless ($resolvedIconOnly)
            <span>{{ $slot }}</span>
        @endunless

        @if (! $loading && filled($resolvedIcon) && $resolvedIconPosition === 'trailing' && ! $resolvedIconOnly)
            <x-icon :name="$resolvedIcon" class="{{ data_get($classMap, 'icon.default') }}" />
        @endif
    </button>
@endif
