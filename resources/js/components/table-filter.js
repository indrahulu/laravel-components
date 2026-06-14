window.createLaravelComponentsTableFilterForm = window.createLaravelComponentsTableFilterForm || function (config = {}) {
    return {
        id: '',
        initialValues: {},
        values: {},
        dependentConfigs: {},
        optionsByKey: {},
        loadingByKey: {},
        errorByKey: {},
        requestTokenByKey: {},
        ...config,

        init() {
            Object.keys(this.dependentConfigs).forEach((childKey) => {
                this.loadingByKey[childKey] = false;
                this.errorByKey[childKey] = null;
            });

            this.initializeDependencies();
        },
        cloneValues(values) {
            return JSON.parse(JSON.stringify(values ?? {}));
        },
        resetDraftState() {
            this.values = this.cloneValues(this.initialValues);

            if (this.$refs.filterForm) {
                this.$refs.filterForm.reset();
            }

            this.initializeDependencies();
        },
        initializeDependencies() {
            const rootKeys = this.resolveRootKeys();

            if (rootKeys.length === 0) {
                Object.keys(this.dependentConfigs).forEach((childKey) => this.refreshDependentOptions(childKey));
                return;
            }

            rootKeys.forEach((rootKey) => this.refreshDependentsRecursive(rootKey));
        },
        resolveRootKeys() {
            const childKeys = Object.keys(this.dependentConfigs);
            return Object.keys(this.values).filter((key) => !childKeys.includes(key));
        },
        normalizeValue(value) {
            if (value === null || value === undefined) {
                return '';
            }

            return String(value);
        },
        onSelectChange(key, value) {
            this.values[key] = this.normalizeValue(value);
            this.refreshDependentsRecursive(key);
        },
        refreshDependentsRecursive(parentKey) {
            const children = this.findChildren(parentKey);
            children.forEach((childKey) => {
                this.refreshDependentOptions(childKey);
                this.refreshDependentsRecursive(childKey);
            });
        },
        findChildren(parentKey) {
            return Object.keys(this.dependentConfigs).filter((key) => this.dependentConfigs[key].dependsOn === parentKey);
        },
        refreshDependentOptions(childKey) {
            const config = this.dependentConfigs[childKey];

            if (!config) {
                this.loadingByKey[childKey] = false;
                return;
            }

            this.errorByKey[childKey] = null;

            if (config.mode === 'ajax') {
                const parentValue = this.normalizeValue(this.values[config.dependsOn] ?? '');

                if (parentValue === '') {
                    this.optionsByKey[childKey] = Array.isArray(config.fallbackOptions) ? config.fallbackOptions : [];
                    this.resetIfInvalid(childKey);
                    this.loadingByKey[childKey] = false;
                    return;
                }

                this.fetchOptionsByAjax(childKey, parentValue);
                return;
            }

            this.loadingByKey[childKey] = true;
            const parentValue = this.normalizeValue(this.values[config.dependsOn] ?? '');

            if (parentValue === '') {
                this.optionsByKey[childKey] = Array.isArray(config.fallbackOptions) ? config.fallbackOptions : [];
                this.resetIfInvalid(childKey);
                this.loadingByKey[childKey] = false;
                return;
            }

            const preloadMap = config.preloadMap && typeof config.preloadMap === 'object' ? config.preloadMap : {};
            const options = preloadMap[parentValue] ?? (Array.isArray(config.fallbackOptions) ? config.fallbackOptions : []);
            this.optionsByKey[childKey] = Array.isArray(options) ? options : [];
            this.resetIfInvalid(childKey);
            this.loadingByKey[childKey] = false;
        },
        fetchOptionsByAjax(childKey, parentValue) {
            const config = this.dependentConfigs[childKey];

            if (!config || !config.ajaxUrl) {
                this.optionsByKey[childKey] = [];
                this.values[childKey] = '';
                this.errorByKey[childKey] = 'Konfigurasi AJAX belum lengkap.';
                return;
            }

            if (!window.axios) {
                this.optionsByKey[childKey] = [];
                this.values[childKey] = '';
                this.errorByKey[childKey] = 'Axios tidak tersedia.';
                return;
            }

            const requestToken = `${Date.now()}-${Math.random()}`;
            this.requestTokenByKey[childKey] = requestToken;
            this.loadingByKey[childKey] = true;
            this.errorByKey[childKey] = null;

            const params = { ...(config.ajaxExtraParams ?? {}) };
            params[config.ajaxParentParam || 'parent_value'] = parentValue;
            const method = this.normalizeValue(config.ajaxMethod).toUpperCase() || 'GET';
            const request = method === 'POST'
                ? window.axios.post(config.ajaxUrl, params)
                : window.axios.get(config.ajaxUrl, { params });

            request.then((response) => {
                if (this.requestTokenByKey[childKey] !== requestToken) {
                    return;
                }

                const payload = Array.isArray(response?.data?.data) ? response.data.data : [];
                const normalized = payload
                    .map((option) => ({
                        value: this.normalizeValue(option?.value ?? ''),
                        label: this.normalizeValue(option?.label ?? ''),
                    }))
                    .filter((option) => option.value !== '' && option.label !== '');

                this.optionsByKey[childKey] = normalized;
                this.resetIfInvalid(childKey);
            }).catch(() => {
                if (this.requestTokenByKey[childKey] !== requestToken) {
                    return;
                }

                this.optionsByKey[childKey] = [];
                this.values[childKey] = '';
                this.errorByKey[childKey] = 'Gagal memuat opsi. Coba pilih ulang parent.';
            }).finally(() => {
                if (this.requestTokenByKey[childKey] !== requestToken) {
                    return;
                }

                this.loadingByKey[childKey] = false;
            });
        },
        resetIfInvalid(childKey) {
            const currentValue = this.normalizeValue(this.values[childKey] ?? '');

            if (currentValue === '') {
                return;
            }

            const options = Array.isArray(this.optionsByKey[childKey]) ? this.optionsByKey[childKey] : [];
            const hasMatch = options.some((option) => this.normalizeValue(option?.value ?? '') === currentValue);

            if (!hasMatch) {
                this.values[childKey] = '';
            }
        },
        isDependentSelect(filterKey) {
            return Object.prototype.hasOwnProperty.call(this.dependentConfigs, filterKey);
        },
        dependentOptions(filterKey) {
            return Array.isArray(this.optionsByKey[filterKey]) ? this.optionsByKey[filterKey] : [];
        },
        isDependentDisabled(filterKey) {
            if (!this.isDependentSelect(filterKey)) {
                return false;
            }

            if (this.loadingByKey[filterKey]) {
                return true;
            }

            return false;
        },
    };
};
