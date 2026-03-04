import './bootstrap';
import '../css/app.css';

import { createApp, h } from 'vue';
import { createInertiaApp } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';

// Ziggy is provided globally by @routes directive in blade template
const ZiggyVue = {
    install(app) {
        app.config.globalProperties.$route = (name, params) => {
            // Ziggy exposes the route() function globally
            if (typeof route !== 'undefined') {
                return route(name, params);
            }
            // Fallback: console warning in development, return safe URL
            if (import.meta.env.DEV) {
                console.warn(`Ziggy not loaded. Route "${name}" cannot be resolved.`);
            }
            // Return a safe fallback - prepend with / to make it a relative URL
            return '/' + name.replace(/\./g, '/');
        };
    }
};

const appName = import.meta.env.VITE_APP_NAME || 'Stock Manager';

createInertiaApp({
    title: (title) => `${title} - ${appName}`,
    resolve: (name) =>
        resolvePageComponent(
            `./Pages/${name}.vue`,
            import.meta.glob('./Pages/**/*.vue'),
        ),
    setup({ el, App, props, plugin }) {
        return createApp({ render: () => h(App, props) })
            .use(plugin)
            .use(ZiggyVue)
            .mount(el);
    },
    progress: {
        color: '#4B5563',
    },
});
