import '../css/app.css';
import '../css/reconfig.css';
import '../css/scss/App.scss';

import { createInertiaApp } from '@inertiajs/react';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { createRoot } from 'react-dom/client';
import { initializeTheme } from './hooks/use-appearance';

const appName = import.meta.env.VITE_APP_NAME || 'Holocron';

createInertiaApp({
    title: (title) => title ? `${title} • ${appName}` : appName,
    resolve: (name) => {
        const separator = name.indexOf('/');
        const moduleName = separator === -1 ? name : name.slice(0, separator);
        const page = separator === -1 ? name : name.slice(separator + 1);

        return resolvePageComponent(
            `./modules/${moduleName}/pages/${page}.tsx`,
            import.meta.glob('./modules/**/pages/**/*.tsx'),
        );
    },
    setup({ el, App, props }) {
        const root = createRoot(el);

        root.render(<App {...props} />);
    },
    progress: {
        color: '#4B5563',
    },
});

// This will set light / dark mode on load...
initializeTheme();
