@php
    $hasHeader = filled($resolvedTitle) || filled($resolvedSubtitle) || isset($actions);
    $resolvedVariantToneClass = data_get(
        $classMap,
        "variant.{$resolvedVariant}.{$resolvedTone}",
        data_get($classMap, 'variant.default.soft')
    );
    $resolvedHighlightLineClass = data_get($classMap, "highlight_line.{$resolvedVariant}", data_get($classMap, 'highlight_line.default'));
    $resolvedContentPaddingClass = $hasHeader
        ? data_get($classMap, 'padding.with_header')
        : data_get($classMap, 'padding.without_header');
@endphp

<{{ $resolvedTag }} {{ $attributes->class([
    data_get($classMap, 'base'),
    $resolvedVariantToneClass,
    $resolvedContentPaddingClass,
]) }}>
    <span class="pointer-events-none absolute inset-x-0 top-0 h-px {{ $resolvedHighlightLineClass }}"></span>

    @if ($hasHeader)
        <header class="{{ data_get($classMap, 'header.container') }}">
            <div class="{{ data_get($classMap, 'header.text_wrap') }}">
                @if (filled($resolvedTitle))
                    <h3 class="{{ data_get($classMap, 'header.title') }}">
                        {{ $resolvedTitle }}
                    </h3>
                @endif

                @if (filled($resolvedSubtitle))
                    <p class="{{ data_get($classMap, 'header.subtitle') }}">
                        {{ $resolvedSubtitle }}
                    </p>
                @endif
            </div>

            @isset($actions)
                <div class="{{ data_get($classMap, 'header.actions') }}">
                    {{ $actions }}
                </div>
            @endisset
        </header>
    @endif

    <div class="{{ data_get($classMap, 'body') }}">
        {{ $slot }}
    </div>

    @isset($footer)
        <footer class="{{ data_get($classMap, 'footer') }}">
            {{ $footer }}
        </footer>
    @endisset
</{{ $resolvedTag }}>

