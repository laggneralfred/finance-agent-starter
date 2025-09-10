import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
    ],
    server: {
        host: true,      // allow connections from Docker network
        port: 5173,      // keep vite dev server on 5173
        hmr: {
            host: 'localhost', // ensure browser connects correctly
        },
    },
});
