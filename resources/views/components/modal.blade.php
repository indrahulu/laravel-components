@once
    <script src="{{ asset('vendor/laravel-components/js/asset-loader.js') }}" defer></script>
    <script src="{{ asset('vendor/laravel-components/js/modal.js') }}" defer></script>
@endonce

<div x-data="window.createLaravelComponentsModal
    ? window.createLaravelComponentsModal(@js($componentConfig))
    : {
        isOpen: @js($initiallyOpen),
        id: @js($id),
        openPayload: null,
        closeOnBackdrop: @js($closeOnBackdrop),
        closeOnEscape: @js($closeOnEscape),
        factoryName: 'createLaravelComponentsModal',
        assetPath: @js(asset('vendor/laravel-components/js/modal.js')),
        init() {
            window.bootstrapLaravelComponentsFallback(this, {
                factoryName: this.factoryName,
                assetPath: this.assetPath,
                componentTag: 'x-comp::modal',
                factoryArgs: () => @js($componentConfig),
                captureState: (instance) => ({
                    isOpen: instance.isOpen === true,
                    openPayload: instance.openPayload ?? null,
                }),
                restoreState: (instance, state) => {
                    if (!state || state.isOpen !== true) {
                        return;
                    }

                    instance.isOpen = true;
                    instance.openPayload = state.openPayload ?? null;

                    if (typeof instance.lockBodyScroll === 'function' && instance.lockScroll) {
                        instance.lockBodyScroll();
                    }
                },
            });
        },
        open() {
            this.isOpen = true;
        },
        close() {
            this.isOpen = false;
            window.dispatchEvent(new CustomEvent('modal:closed', { detail: { id: this.id } }));
            this.openPayload = null;
        },
        toggle() {
            this.isOpen ? this.close() : this.open();
        },
        handleBackdropClick() {
            if (this.closeOnBackdrop) {
                this.close();
            }
        },
        handleEscape() {
            if (this.isOpen && this.closeOnEscape) {
                this.close();
            }
        },
        handleOpenEvent(event) {
            if (event?.detail && event.detail.id === this.id) {
                this.openPayload = event.detail.payload ? event.detail.payload : null;
                this.open();
            }
        },
        handleCloseEvent(event) {
            if (event?.detail && event.detail.id === this.id) {
                this.close();
            }
        },
        handleToggleEvent(event) {
            if (event?.detail && event.detail.id === this.id) {
                this.toggle();
            }
        },
    }"
    x-on:modal:open.window="handleOpenEvent($event)"
    x-on:modal:close.window="handleCloseEvent($event)"
    x-on:modal:toggle.window="handleToggleEvent($event)"
    x-on:keydown.escape.window="handleEscape()"
    data-modal-id="{{ $id }}">
    <div class="{{ data_get($classMap, 'root') }}" x-cloak>
        <div x-show="isOpen" x-transition.opacity.duration.100ms class="{{ data_get($classMap, 'overlay') }}"
            @click="handleBackdropClick()"></div>

        <div class="{{ data_get($classMap, 'viewport.base') }} {{ data_get($classMap, "viewport.scroll.{$resolvedScrollMode}") }}">
            <div class="{{ data_get($classMap, 'align') }}">
                <div x-show="isOpen" x-transition:enter="transition duration-200 ease-out"
                    x-transition:enter-start="opacity-0 translate-y-6 scale-[0.985]"
                    x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                    x-transition:leave="transition duration-200 ease-in"
                    x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                    x-transition:leave-end="opacity-0 translate-y-6 scale-[0.985]"
                    x-ref="modalPanel"
                    tabindex="-1"
                    role="dialog"
                    aria-modal="true"
                    @if (filled($resolvedLabelledBy)) aria-labelledby="{{ $resolvedLabelledBy }}" @endif
                    @if (filled($resolvedDescribedBy)) aria-describedby="{{ $resolvedDescribedBy }}" @endif
                    data-testid="modal-panel"
                    class="{{ data_get($classMap, 'panel.base') }} {{ data_get($classMap, "panel.size.{$resolvedSize}") }} {{ $resolvedUsePanelOverflowVisible ? data_get($classMap, 'panel.overflow.visible') : data_get($classMap, 'panel.overflow.hidden') }}">
                    @if (isset($header) || filled($resolvedTitle) || filled($resolvedDescription) || $showCloseButton)
                        <header class="{{ data_get($classMap, 'header.container') }}">
                            <div class="{{ data_get($classMap, 'header.text_wrap') }}">
                                @isset($header)
                                    {{ $header }}
                                @else
                                    @if (filled($resolvedTitle))
                                        <h2 id="{{ $resolvedTitleId }}" class="{{ data_get($classMap, 'header.title') }}">
                                            {{ $resolvedTitle }}
                                        </h2>
                                    @endif

                                    @if (filled($resolvedDescription))
                                        <p id="{{ $resolvedDescriptionId }}" class="{{ data_get($classMap, 'header.description') }}">
                                            {{ $resolvedDescription }}
                                        </p>
                                    @endif
                                @endisset
                            </div>

                            @if ($showCloseButton)
                                <button type="button" class="{{ data_get($classMap, 'close_button') }}" @click="close()">
                                    <span class="{{ data_get($classMap, 'sr_only') }}">Tutup modal</span>
                                    <x-icon name="lucide-x" class="h-4 w-4" />
                                </button>
                            @endif
                        </header>
                    @endif

                    <div class="{{ data_get($classMap, 'content.base') }} {{ data_get($classMap, "content.scroll.{$resolvedScrollMode}") }}">
                        {{ $slot }}
                    </div>

                    @isset($footer)
                        <footer class="{{ data_get($classMap, 'footer') }}">
                            {{ $footer }}
                        </footer>
                    @endisset
                </div>
            </div>
        </div>
    </div>
</div>
