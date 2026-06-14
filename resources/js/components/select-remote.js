window.createLaravelComponentsSelectRemote = window.createLaravelComponentsSelectRemote || function (config = {}) {
    return {
        isOpen: false,
        openedByUser: false,
        searchTerm: '',
        highlightedIndex: -1,
        selectedValue: '',
        selectedOption: null,
        fetchedOptions: [],
        cache: {},
        emitEventName: '',
        listenEventName: '',
        parentQueryParam: '',
        parentInitialValue: '',
        parentValue: '',
        remoteUrl: '',
        searchParam: 'filter[search]',
        httpMethod: 'GET',
        minChars: 3,
        debounceMs: 300,
        maxResults: 20,
        optionValuePath: 'id',
        optionLabelPath: 'attributes.label',
        responseDataPath: 'data',
        requestParams: {},
        cacheStrategy: 'memory',
        initialIdParam: 'filter[id]',
        staticDisabled: false,
        clearable: true,
        clearSearchOnClear: true,
        placeholderText: 'Pilih opsi',
        helperMinCharsText: 'Ketik minimal 3 huruf',
        helperNoParentText: 'Pilih parent dulu',
        loadingText: 'Memuat...',
        emptySearchText: 'Tidak ada hasil',
        errorText: 'Gagal memuat data',
        retryText: 'Coba lagi',
        isLoading: false,
        isHydratingInitialValue: false,
        hasSearched: false,
        hasError: false,
        activeRequestToken: '',
        searchTimer: null,
        abortController: null,
        parentChangeHandler: null,
        ...config,

        init() {
            if (this.isDependent() && this.normalizeValue(this.parentValue) === '') {
                const normalizedInitialParentValue = this.normalizeValue(this.parentInitialValue);

                if (normalizedInitialParentValue !== '') {
                    this.parentValue = normalizedInitialParentValue;
                }
            }

            if (this.listenEventName !== '') {
                this.parentChangeHandler = (event) => {
                    this.handleParentChange(event?.detail?.value ?? '');
                };
                window.addEventListener(this.listenEventName, this.parentChangeHandler);
            }

            this.$watch('searchTerm', () => {
                this.scheduleSearch();
            });

            this.$watch('selectedValue', (value) => {
                const normalizedValue = this.normalizeValue(value);

                if (normalizedValue === '') {
                    this.selectedOption = null;
                    return;
                }

                const selectedOptionValue = this.normalizeValue(this.selectedOption?.value ?? '');

                if (selectedOptionValue === normalizedValue) {
                    return;
                }

                this.selectedOption = null;
                this.hydrateSelectedOptionFromApi();
            });

            this.hydrateSelectedOptionFromApi();
        },
        destroy() {
            if (this.listenEventName !== '' && this.parentChangeHandler) {
                window.removeEventListener(this.listenEventName, this.parentChangeHandler);
            }

            this.stopActiveRequest();
        },
        normalizeValue(value) {
            if (value === null || value === undefined) {
                return '';
            }

            return String(value);
        },
        getNestedValue(source, path) {
            const segments = String(path).split('.').filter((segment) => segment !== '');
            let current = source;

            for (const segment of segments) {
                if (current === null || current === undefined || typeof current !== 'object') {
                    return null;
                }

                current = current[segment];
            }

            return current;
        },
        extractPathValue(source, path) {
            const segments = String(path).split('.').filter((segment) => segment !== '');
            let current = source;

            for (const segment of segments) {
                if (current === null || current === undefined || typeof current !== 'object') {
                    return '';
                }

                current = current[segment];
            }

            return current;
        },
        normalizeRemoteOption(rawOption) {
            const rawValue = this.extractPathValue(rawOption, this.optionValuePath);
            const rawLabel = this.extractPathValue(rawOption, this.optionLabelPath);
            const value = this.normalizeValue(rawValue);
            const label = this.normalizeValue(rawLabel);

            if (value === '' || label === '') {
                return null;
            }

            return { value, label };
        },
        normalizeRemoteOptions(items) {
            if (!Array.isArray(items)) {
                return [];
            }

            return items
                .map((item) => this.normalizeRemoteOption(item))
                .filter((item) => item !== null);
        },
        currentSelectedLabel() {
            if (this.selectedOption && this.normalizeValue(this.selectedOption.value) === this.normalizeValue(this.selectedValue)) {
                return this.normalizeValue(this.selectedOption.label);
            }

            const match = this.fetchedOptions.find((option) => this.normalizeValue(option.value) === this.normalizeValue(this.selectedValue));

            return match ? this.normalizeValue(match.label) : '';
        },
        currentDisplayText() {
            const selectedLabel = this.currentSelectedLabel();

            return selectedLabel !== '' ? selectedLabel : this.placeholderText;
        },
        isDependent() {
            return this.listenEventName !== '' && this.parentQueryParam !== '';
        },
        canFetchWithCurrentState() {
            if (this.remoteUrl === '') {
                return false;
            }

            if (this.isDependent() && this.normalizeValue(this.parentValue) === '') {
                return false;
            }

            return this.normalizeValue(this.searchTerm).trim().length >= this.minChars;
        },
        buildCacheKey(searchTerm) {
            if (this.cacheStrategy === 'none') {
                return '';
            }

            const normalizedSearch = this.normalizeValue(searchTerm).trim().toLowerCase();
            const normalizedParent = this.normalizeValue(this.parentValue);

            return `${normalizedParent}::${normalizedSearch}`;
        },
        generateRequestToken() {
            return `${Date.now()}-${Math.random()}`;
        },
        closePanel() {
            this.isOpen = false;
            this.openedByUser = false;
            this.highlightedIndex = -1;
        },
        openPanelByUser() {
            if (this.isComponentDisabled()) {
                return;
            }

            this.openedByUser = true;
            this.isOpen = true;
            this.highlightedIndex = this.firstSelectableIndex();
            this.$nextTick(() => {
                this.$refs.searchInput?.focus();
            });
        },
        togglePanelByUser() {
            if (this.isOpen) {
                this.closePanel();
                return;
            }

            this.openPanelByUser();
        },
        isComponentDisabled() {
            return this.staticDisabled;
        },
        canClear() {
            return this.clearable && this.normalizeValue(this.selectedValue) !== '' && !this.isComponentDisabled();
        },
        clearSelection(closePanel = false) {
            this.selectedValue = '';
            this.selectedOption = null;

            if (this.clearSearchOnClear) {
                this.searchTerm = '';
                this.fetchedOptions = [];
                this.hasSearched = false;
                this.hasError = false;
                this.stopActiveRequest();
            }

            this.emitSelectionEvent('');
            this.dispatchInputEvents();

            if (closePanel) {
                this.closePanel();
            }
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
        dispatchInputEvents() {
            this.$nextTick(() => {
                if (!this.$refs.valueInput) {
                    return;
                }

                this.$refs.valueInput.dispatchEvent(new Event('input', { bubbles: true }));
                this.$refs.valueInput.dispatchEvent(new Event('change', { bubbles: true }));
            });
        },
        selectedPinnedOption() {
            const selectedValue = this.normalizeValue(this.selectedValue);
            const selectedLabel = this.currentSelectedLabel();

            if (selectedValue === '' || selectedLabel === '') {
                return null;
            }

            return {
                value: selectedValue,
                label: selectedLabel,
            };
        },
        mergedOptions() {
            const selected = this.selectedPinnedOption();
            const options = [];

            if (selected) {
                options.push(selected);
            }

            this.fetchedOptions.forEach((option) => {
                if (selected && this.normalizeValue(option.value) === this.normalizeValue(selected.value)) {
                    return;
                }

                options.push(option);
            });

            return options;
        },
        firstSelectableIndex() {
            return this.mergedOptions().length > 0 ? 0 : -1;
        },
        isSelected(optionValue) {
            return this.normalizeValue(optionValue) === this.normalizeValue(this.selectedValue);
        },
        selectOption(option) {
            const optionValue = this.normalizeValue(option?.value ?? '');
            const optionLabel = this.normalizeValue(option?.label ?? '');

            if (optionValue === '' || optionLabel === '') {
                return;
            }

            this.selectedValue = optionValue;
            this.selectedOption = {
                value: optionValue,
                label: optionLabel,
            };
            this.emitSelectionEvent(optionValue);
            this.dispatchInputEvents();
            this.closePanel();
        },
        moveHighlight(step) {
            const options = this.mergedOptions();

            if (options.length === 0) {
                this.highlightedIndex = -1;
                return;
            }

            if (this.highlightedIndex < 0) {
                this.highlightedIndex = 0;
                return;
            }

            const lastIndex = options.length - 1;
            let nextIndex = this.highlightedIndex + step;

            if (nextIndex < 0) {
                nextIndex = lastIndex;
            }
            if (nextIndex > lastIndex) {
                nextIndex = 0;
            }

            this.highlightedIndex = nextIndex;
        },
        selectHighlighted() {
            const options = this.mergedOptions();

            if (this.highlightedIndex < 0 || this.highlightedIndex >= options.length) {
                return;
            }

            this.selectOption(options[this.highlightedIndex]);
        },
        handleModalClose(event) {
            const closedModalId = this.normalizeValue(event?.detail?.id ?? '');

            if (closedModalId === '') {
                return;
            }

            const parentModal = this.$el?.closest('[data-modal-id]');
            const parentModalId = this.normalizeValue(parentModal?.dataset?.modalId ?? '');

            if (parentModalId === '' || parentModalId !== closedModalId) {
                return;
            }

            this.closePanel();
            this.clearSelection(false);
        },
        handleParentChange(parentValue) {
            const hadSelectedValue = this.normalizeValue(this.selectedValue) !== '';

            this.parentValue = this.normalizeValue(parentValue);
            this.closePanel();
            this.searchTerm = '';
            this.selectedValue = '';
            this.selectedOption = null;
            this.fetchedOptions = [];
            this.hasSearched = false;
            this.hasError = false;
            this.stopActiveRequest();

            if (hadSelectedValue) {
                this.emitSelectionEvent('');
                this.dispatchInputEvents();
            }
        },
        stopActiveRequest() {
            if (this.searchTimer) {
                clearTimeout(this.searchTimer);
            }

            this.searchTimer = null;
            this.activeRequestToken = this.generateRequestToken();
            this.isLoading = false;

            if (this.abortController) {
                this.abortController.abort();
            }
        },
        scheduleSearch() {
            if (this.searchTimer) {
                clearTimeout(this.searchTimer);
            }

            this.searchTimer = setTimeout(() => {
                this.searchTimer = null;
                this.performSearch();
            }, this.debounceMs);
        },
        performSearch() {
            const normalizedSearch = this.normalizeValue(this.searchTerm).trim();

            this.hasError = false;
            this.hasSearched = normalizedSearch.length >= this.minChars;

            if (!this.canFetchWithCurrentState()) {
                this.stopActiveRequest();
                this.fetchedOptions = [];
                return;
            }

            const cacheKey = this.buildCacheKey(normalizedSearch);
            if (cacheKey !== '' && Array.isArray(this.cache[cacheKey])) {
                this.stopActiveRequest();
                this.fetchedOptions = this.cache[cacheKey];
                return;
            }

            this.fetchOptions(normalizedSearch, cacheKey);
        },
        buildRequestPayload(searchTerm) {
            const payload = { ...this.requestParams };
            payload[this.searchParam] = searchTerm;
            payload['page[limit]'] = this.maxResults;

            if (this.isDependent()) {
                payload[this.parentQueryParam] = this.normalizeValue(this.parentValue);
            }

            return payload;
        },
        buildResolveByIdPayload() {
            const payload = { ...this.requestParams };
            payload[this.initialIdParam] = this.normalizeValue(this.selectedValue);

            if (this.isDependent()) {
                payload[this.parentQueryParam] = this.normalizeValue(this.parentValue);
            }

            return payload;
        },
        async hydrateSelectedOptionFromApi() {
            const selectedValue = this.normalizeValue(this.selectedValue);

            if (selectedValue === '' || this.remoteUrl === '' || this.selectedOption) {
                return;
            }

            if (this.isDependent() && this.normalizeValue(this.parentValue) === '') {
                return;
            }

            if (!window.axios) {
                this.selectedOption = {
                    value: selectedValue,
                    label: selectedValue,
                };

                return;
            }

            if (this.abortController) {
                this.abortController.abort();
            }

            const requestToken = this.generateRequestToken();
            this.activeRequestToken = requestToken;
            this.abortController = new AbortController();
            this.isHydratingInitialValue = true;
            this.isLoading = true;
            this.hasError = false;
            const payload = this.buildResolveByIdPayload();

            try {
                const response = this.httpMethod === 'POST'
                    ? await window.axios.post(this.remoteUrl, payload, { signal: this.abortController.signal })
                    : await window.axios.get(this.remoteUrl, { params: payload, signal: this.abortController.signal });

                if (this.activeRequestToken !== requestToken) {
                    return;
                }

                if (this.normalizeValue(this.selectedValue) !== selectedValue) {
                    return;
                }

                const responseData = this.getNestedValue(response?.data, this.responseDataPath);
                const options = this.normalizeRemoteOptions(responseData ?? []);
                const option = options.find((item) => this.normalizeValue(item.value) === selectedValue) ?? options[0] ?? null;

                this.selectedOption = option ?? {
                    value: selectedValue,
                    label: selectedValue,
                };
            } catch (error) {
                const errorName = this.normalizeValue(error?.name ?? '');
                const errorCode = this.normalizeValue(error?.code ?? '');
                const isAbort = errorName === 'AbortError' || errorName === 'CanceledError' || errorCode === 'ERR_CANCELED';

                if (isAbort || this.activeRequestToken !== requestToken) {
                    return;
                }

                this.selectedOption = {
                    value: selectedValue,
                    label: selectedValue,
                };
            } finally {
                if (this.activeRequestToken === requestToken) {
                    this.isHydratingInitialValue = false;
                    this.isLoading = false;
                }
            }
        },
        async fetchOptions(searchTerm, cacheKey) {
            if (!window.axios) {
                this.isLoading = false;
                this.hasError = true;
                this.fetchedOptions = [];
                return;
            }

            if (this.abortController) {
                this.abortController.abort();
            }

            const requestToken = this.generateRequestToken();
            this.activeRequestToken = requestToken;
            this.abortController = new AbortController();
            this.isLoading = true;
            const payload = this.buildRequestPayload(searchTerm);

            try {
                const response = this.httpMethod === 'POST'
                    ? await window.axios.post(this.remoteUrl, payload, { signal: this.abortController.signal })
                    : await window.axios.get(this.remoteUrl, { params: payload, signal: this.abortController.signal });

                if (this.activeRequestToken !== requestToken) {
                    return;
                }

                const responseData = this.getNestedValue(response?.data, this.responseDataPath);
                const resolvedOptions = this.normalizeRemoteOptions(responseData ?? []);

                if (cacheKey !== '') {
                    this.cache[cacheKey] = resolvedOptions;
                }

                this.fetchedOptions = resolvedOptions;
                this.hasError = false;
            } catch (error) {
                const errorName = this.normalizeValue(error?.name ?? '');
                const errorCode = this.normalizeValue(error?.code ?? '');
                const isAbort = errorName === 'AbortError' || errorName === 'CanceledError' || errorCode === 'ERR_CANCELED';

                if (isAbort || this.activeRequestToken !== requestToken) {
                    return;
                }

                this.hasError = true;
                this.fetchedOptions = [];
            } finally {
                if (this.activeRequestToken === requestToken) {
                    this.isLoading = false;
                }
            }
        },
        stateMessage() {
            const termLength = this.normalizeValue(this.searchTerm).trim().length;

            if (this.isDependent() && this.normalizeValue(this.parentValue) === '') {
                return this.helperNoParentText;
            }

            if (termLength < this.minChars) {
                return this.helperMinCharsText;
            }

            if (this.isLoading) {
                return this.loadingText;
            }

            if (this.hasError) {
                return this.errorText;
            }

            if (this.hasSearched && this.mergedOptions().length === 0) {
                return this.emptySearchText;
            }

            return '';
        },
        shouldShowStateMessage() {
            return this.stateMessage() !== '';
        },
    };
};
