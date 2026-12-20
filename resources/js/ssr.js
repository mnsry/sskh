import { createInertiaApp } from '@inertiajs/vue3';
import createServer from '@inertiajs/vue3/server';
import { createSSRApp, h } from 'vue';
import { renderToString } from 'vue/server-renderer';

import { can, canAny, canAll } from '@/Helpers/permissions';

const pages = import.meta.glob('./Pages/**/*.vue');

createServer((page) =>
    createInertiaApp({
        page,

        render: renderToString,

        resolve: (name) => {
            const pageImport = pages[`./Pages/${name}.vue`];

            if (!pageImport) {
                throw new Error(`Page not found: ${name}`);
            }

            return pageImport();
        },

        setup({ App, props, plugin }) {
            const app = createSSRApp({
                render: () => h(App, props),
            });

            app.config.globalProperties.$can = can;
            app.config.globalProperties.$canAny = canAny;
            app.config.globalProperties.$canAll = canAll;

            app.use(plugin);

            return app;
        },
    })
);
