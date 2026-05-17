import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
    ],
    build: {
        // Ensure all assets are bundled for offline use
        rollupOptions: {
            output: {
                manualChunks: undefined,
            },
        },
        // Copy to public/build for production
        outDir: 'public/build',
    },
    server: {
        // Allow LAN access during development
        host: '0.0.0.0',
    },
});

