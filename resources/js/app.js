import '../css/app.css';
import { setupPush } from './firebase-notification';
import { createApp, h } from 'vue';
import { createInertiaApp, router } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import {can,canAny,canAll,} from '@/Helpers/permissions';

createInertiaApp({
    resolve: (name) =>
        resolvePageComponent(
            `./Pages/${name}.vue`,
            import.meta.glob('./Pages/**/*.vue')
        ),

    setup({ el, App, props, plugin }) {
        const app = createApp({
            render: () => h(App, props),
        });

        app.config.globalProperties.$can = can;
        app.config.globalProperties.$canAny = canAny;
        app.config.globalProperties.$canAll = canAll;

        app.use(plugin);
        app.mount(el);

        // بارگذاری اول (مثلاً بعد از رفرش)
        if (props.initialPage.props.auth?.user) {
            setupPush();
        }

        // بعد از هر ناوبری Inertia (مثل لاگین بدون رفرش)
        router.on('navigate', (event) => {
            if (event.detail.page.props.auth?.user) {
                setupPush();
            }
        });
    },

    progress: {
        color: '#4B5563',
    },
});
