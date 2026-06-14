window.createLaravelComponentsSelectCascade = window.createLaravelComponentsSelectCascade || function (config) {
    return {
        initialOptions: config.initialOptions ?? [],
        dynamicOptions: config.dynamicOptions ?? [],
        selectedValue: config.selectedValue ?? '',
        emitEventName: config.emitEventName ?? '',
        listenEventName: config.listenEventName ?? '',
        ajaxUrl: config.ajaxUrl ?? '',
        ajaxParam: config.ajaxParam ?? 'parent_value',
        ajaxMethod: config.ajaxMethod ?? 'GET',
        ajaxDataKey: config.ajaxDataKey ?? 'data',
        staticDisabled: config.staticDisabled ?? false,
        placeholderText: config.placeholderText ?? '',
        debugEnabled: config.debugEnabled ?? false,
        isLoading: false,
        requestToken: '',
        lastParentValue: null,
        init() {
            this.attachSelectChangeListener();
            this.syncSelectedFromDom();

            if (this.isAjaxConsumer()) {
                this.renderOptionsToDom();
                this.registerEventListener();
            }
        },
        isAjaxConsumer() {
            return this.listenEventName !== '' && this.ajaxUrl !== '';
        },
        attachSelectChangeListener() {
            if (!this.$refs.select) {
                return;
            }

            this.$refs.select.addEventListener('change', (event) => {
                this.handleSelectChange(event);
            });
        },
        registerEventListener() {
            window.addEventListener(this.listenEventName, (event) => {
                this.handleParentChange(event?.detail?.value ?? '');
            });
        },
        normalizeValue(value) {
            if (value === null || value === undefined) {
                return '';
            }

            return String(value);
        },
        generateRequestToken() {
            return `${Date.now()}-${Math.random()}`;
        },
        debugLog(eventName, payload = {}) {
            if (!this.debugEnabled) {
                return;
            }

            console.debug('[x-comp::select][cascade]', eventName, payload);
        },
        normalizeOptions(options) {
            if (!Array.isArray(options)) {
                return [];
            }

            return options
                .map((option) => ({
                    value: this.normalizeValue(option?.value ?? ''),
                    label: this.normalizeValue(option?.label ?? ''),
                }))
                .filter((option) => option.value !== '' && option.label !== '');
        },
        currentOptions() {
            if (this.isAjaxConsumer()) {
                return this.dynamicOptions;
            }

            return this.initialOptions;
        },
        isSelectDisabled() {
            if (this.isAjaxConsumer()) {
                return this.staticDisabled || this.isLoading;
            }

            return this.staticDisabled;
        },
        syncSelectedFromDom() {
            if (!this.$refs.select) {
                return;
            }

            this.selectedValue = this.normalizeValue(this.$refs.select.value);
        },
        renderOptionsToDom() {
            this.$nextTick(() => {
                if (!this.$refs.select || !this.isAjaxConsumer()) {
                    return;
                }

                const selectElement = this.$refs.select;
                const fragment = document.createDocumentFragment();

                if (this.placeholderText !== '') {
                    const placeholderOption = document.createElement('option');
                    placeholderOption.value = '';
                    placeholderOption.textContent = this.placeholderText;
                    fragment.appendChild(placeholderOption);
                }

                this.currentOptions().forEach((option) => {
                    const optionElement = document.createElement('option');
                    optionElement.value = this.normalizeValue(option?.value ?? '');
                    optionElement.textContent = this.normalizeValue(option?.label ?? '');
                    fragment.appendChild(optionElement);
                });

                selectElement.replaceChildren(fragment);
                selectElement.value = this.normalizeValue(this.selectedValue);
            });
        },
        emitSelectionEvent(value) {
            if (this.emitEventName === '') {
                return;
            }

            window.dispatchEvent(new CustomEvent(this.emitEventName, {
                detail: {
                    value: this.normalizeValue(value),
                },
            }));
        },
        handleSelectChange(event) {
            const value = this.normalizeValue(event?.target?.value ?? '');
            this.selectedValue = value;
            this.emitSelectionEvent(value);
        },
        handleParentChange(parentValue) {
            if (!this.isAjaxConsumer()) {
                return;
            }

            const normalizedParentValue = this.normalizeValue(parentValue);
            this.debugLog('parent-change', {
                incomingParentValue: normalizedParentValue,
                previousParentValue: this.lastParentValue,
            });

            if (this.lastParentValue !== null && this.lastParentValue === normalizedParentValue) {
                this.debugLog('parent-change-skipped', { parentValue: normalizedParentValue });
                return;
            }

            this.lastParentValue = normalizedParentValue;
            this.requestToken = this.generateRequestToken();
            this.dynamicOptions = [];
            this.selectedValue = '';
            this.renderOptionsToDom();
            this.applyValueToDom('');
            this.debugLog('reset', { parentValue: normalizedParentValue });

            if (normalizedParentValue === '') {
                this.isLoading = false;
                this.debugLog('reset-no-fetch', { parentValue: normalizedParentValue });
                return;
            }

            this.fetchDependentOptions(normalizedParentValue);
        },
        resolvePayload(data) {
            if (!data || typeof data !== 'object') {
                return [];
            }

            const payload = data[this.ajaxDataKey];

            return Array.isArray(payload) ? payload : [];
        },
        fetchDependentOptions(parentValue) {
            if (!window.axios) {
                this.requestToken = this.generateRequestToken();
                this.isLoading = false;
                this.debugLog('fetch-skip-no-axios', { parentValue });
                return;
            }

            const requestToken = this.generateRequestToken();
            this.requestToken = requestToken;
            this.isLoading = true;
            this.debugLog('fetch-start', { parentValue, requestToken });

            const params = {};
            params[this.ajaxParam] = parentValue;

            const request = this.ajaxMethod === 'POST'
                ? window.axios.post(this.ajaxUrl, params)
                : window.axios.get(this.ajaxUrl, { params });

            request.then((response) => {
                if (this.requestToken !== requestToken) {
                    this.debugLog('fetch-ignored-stale', { parentValue, requestToken, stage: 'then' });
                    return;
                }

                this.dynamicOptions = this.normalizeOptions(this.resolvePayload(response?.data));
                this.renderOptionsToDom();
                this.debugLog('fetch-success', {
                    parentValue,
                    requestToken,
                    optionCount: this.dynamicOptions.length,
                });
            }).catch(() => {
                if (this.requestToken !== requestToken) {
                    this.debugLog('fetch-ignored-stale', { parentValue, requestToken, stage: 'catch' });
                    return;
                }

                this.dynamicOptions = [];
                this.renderOptionsToDom();
                this.debugLog('fetch-error', { parentValue, requestToken });
            }).finally(() => {
                if (this.requestToken !== requestToken) {
                    this.debugLog('fetch-ignored-stale', { parentValue, requestToken, stage: 'finally' });
                    return;
                }

                this.isLoading = false;
            });
        },
        applyValueToDom(value) {
            this.$nextTick(() => {
                if (!this.$refs.select) {
                    return;
                }

                this.$refs.select.value = this.normalizeValue(value);
                this.$refs.select.dispatchEvent(new Event('input', { bubbles: true }));
                this.$refs.select.dispatchEvent(new Event('change', { bubbles: true }));
            });
        },
    };
};
