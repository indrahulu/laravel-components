window.loadLaravelComponentsAsset = window.loadLaravelComponentsAsset || function (path) {
    if (typeof path !== 'string' || path === '') {
        return Promise.reject(new Error('Empty asset path'));
    }

    if (!window.__lcAssetLoaders || typeof window.__lcAssetLoaders !== 'object') {
        window.__lcAssetLoaders = {};
    }

    if (window.__lcAssetLoaders[path]) {
        return window.__lcAssetLoaders[path];
    }

    window.__lcAssetLoaders[path] = new Promise((resolve, reject) => {
        const script = document.createElement('script');
        script.src = path;
        script.defer = true;
        script.onload = () => resolve();
        script.onerror = () => reject(new Error(`Failed to load ${path}`));
        document.head.appendChild(script);
    });

    return window.__lcAssetLoaders[path];
};

window.bootstrapLaravelComponentsFallback = window.bootstrapLaravelComponentsFallback || function (instance, options = {}) {
    if (!instance || typeof instance !== 'object') {
        return;
    }

    const factoryName = typeof options.factoryName === 'string' ? options.factoryName : '';
    const assetPath = typeof options.assetPath === 'string' ? options.assetPath : '';
    const componentTag = typeof options.componentTag === 'string' ? options.componentTag : 'x-comp::component';

    if (factoryName === '' || assetPath === '') {
        console.error(`[${componentTag}] Missing fallback bootstrap configuration.`);
        return;
    }

    if (instance.__lcFactoryBootstrapped || instance.__lcFactoryBootstrapping) {
        return;
    }

    const resolveFactory = () => window[factoryName];

    const upgrade = () => {
        const factory = resolveFactory();

        if (typeof factory !== 'function') {
            return false;
        }

        const previousState = typeof options.captureState === 'function'
            ? options.captureState(instance)
            : null;
        const factoryArgs = typeof options.factoryArgs === 'function'
            ? options.factoryArgs(instance)
            : undefined;
        const factoryInstance = factory(factoryArgs);

        if (!factoryInstance || typeof factoryInstance !== 'object') {
            console.error(`[${componentTag}] Factory did not return an object instance.`);
            return false;
        }

        Object.assign(instance, factoryInstance);

        if (typeof options.restoreState === 'function') {
            options.restoreState(instance, previousState);
        }

        instance.__lcFactoryBootstrapped = true;
        instance.__lcFactoryBootstrapping = false;

        if (typeof instance.init === 'function') {
            instance.init();
        }

        return true;
    };

    if (upgrade()) {
        return;
    }

    instance.__lcFactoryBootstrapping = true;

    window.loadLaravelComponentsAsset(assetPath).then(() => {
        if (upgrade()) {
            return;
        }

        instance.__lcFactoryBootstrapping = false;
        console.error(`[${componentTag}] Asset loaded, but factory "${factoryName}" is unavailable.`);
    }).catch((error) => {
        instance.__lcFactoryBootstrapping = false;
        console.error(`[${componentTag}] Failed loading component asset.`, error);
    });
};
