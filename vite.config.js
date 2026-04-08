import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { fileURLToPath, URL } from 'node:url';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                'resources/js/admin-charts.js',
            ],
            refresh: true,
        }),
    ],
    resolve: {
        alias: {
            alpinejs: fileURLToPath(new URL('./node_modules/alpinejs/dist/module.esm.js', import.meta.url)),
        },
    },
    optimizeDeps: {
        include: ['alpinejs'],
    },
    server: {
        hmr: {
            host: 'localhost',
        },
    },
});
