const getLaravelComponentsModalStateStore = () => {
    if (!window.__lcModalState || typeof window.__lcModalState !== 'object') {
        window.__lcModalState = {};
    }

    return window.__lcModalState;
};

const readLaravelComponentsModalState = (id) => {
    if (typeof id !== 'string' || id === '') {
        return null;
    }

    const store = getLaravelComponentsModalStateStore();
    const persistedState = store[id];

    if (!persistedState || typeof persistedState !== 'object') {
        return null;
    }

    return {
        isOpen: persistedState.isOpen === true,
        openPayload: Object.prototype.hasOwnProperty.call(persistedState, 'openPayload')
            ? persistedState.openPayload
            : null,
    };
};

const writeLaravelComponentsModalState = (id, state) => {
    if (typeof id !== 'string' || id === '' || !state || typeof state !== 'object') {
        return;
    }

    const store = getLaravelComponentsModalStateStore();

    store[id] = {
        isOpen: state.isOpen === true,
        openPayload: Object.prototype.hasOwnProperty.call(state, 'openPayload')
            ? state.openPayload
            : null,
    };
};

window.createLaravelComponentsModal = window.createLaravelComponentsModal || function (config = {}) {
    return {
        isOpen: false,
        id: '',
        openPayload: null,
        lockScroll: true,
        closeOnBackdrop: true,
        closeOnEscape: true,
        onOpenExpression: null,
        onCloseExpression: null,
        panelTransitionDuration: 200,
        closeScrollTimer: null,
        ...config,

        init() {
            const persistedState = readLaravelComponentsModalState(this.id);

            if (persistedState !== null) {
                this.isOpen = persistedState.isOpen;
                this.openPayload = persistedState.openPayload;
            }

            this.persistState();

            if (this.isOpen && this.lockScroll) {
                this.lockBodyScroll();
            }
        },
        destroy() {
            if (this.closeScrollTimer) {
                clearTimeout(this.closeScrollTimer);
                this.closeScrollTimer = null;
            }

            this.unlockBodyScroll();
            this.persistState();
        },
        runHook(expression) {
            if (!expression) {
                return;
            }

            const run = new Function('$dispatch', '$id', '$payload', expression);
            run(this.$dispatch.bind(this), this.id, this.openPayload);
        },
        persistState() {
            writeLaravelComponentsModalState(this.id, {
                isOpen: this.isOpen,
                openPayload: this.openPayload,
            });
        },
        lockBodyScroll() {
            document.body.classList.add('overflow-hidden');
            document.documentElement.classList.add('overflow-hidden');
        },
        unlockBodyScroll() {
            document.body.classList.remove('overflow-hidden');
            document.documentElement.classList.remove('overflow-hidden');
        },
        open() {
            if (this.isOpen) {
                return;
            }

            if (this.closeScrollTimer) {
                clearTimeout(this.closeScrollTimer);
                this.closeScrollTimer = null;
            }

            this.isOpen = true;
            this.persistState();

            if (this.lockScroll) {
                this.lockBodyScroll();
            }

            this.$nextTick(() => {
                this.$refs.modalPanel?.focus();
            });

            this.runHook(this.onOpenExpression);
        },
        close() {
            if (!this.isOpen) {
                return;
            }

            this.isOpen = false;
            this.runHook(this.onCloseExpression);
            this.dispatchClosedEvent();
            this.openPayload = null;
            this.persistState();

            if (!this.lockScroll) {
                return;
            }

            if (this.closeScrollTimer) {
                clearTimeout(this.closeScrollTimer);
            }

            this.closeScrollTimer = setTimeout(() => {
                if (!this.isOpen) {
                    this.unlockBodyScroll();
                }

                this.closeScrollTimer = null;
            }, this.panelTransitionDuration);
        },
        toggle() {
            if (this.isOpen) {
                this.close();
                return;
            }

            this.open();
        },
        dispatchClosedEvent() {
            window.dispatchEvent(new CustomEvent('modal:closed', {
                detail: {
                    id: this.id,
                },
            }));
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
            if (!event?.detail || event.detail.id !== this.id) {
                return;
            }

            this.openPayload = event.detail.payload ? event.detail.payload : null;
            this.persistState();
            this.open();
        },
        handleCloseEvent(event) {
            if (!event?.detail || event.detail.id !== this.id) {
                return;
            }

            this.close();
        },
        handleToggleEvent(event) {
            if (!event?.detail || event.detail.id !== this.id) {
                return;
            }

            this.toggle();
        },
    };
};
