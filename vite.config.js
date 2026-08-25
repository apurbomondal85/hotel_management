import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                // Public/frontend website assets
                'resources/sass/public_assets/app.scss',
                'resources/js/public_assets/app.js',

                // Admin panel assets
                'resources/sass/admin_assets/app.scss',
                'resources/js/admin_assets/app.js',

                // Kept temporarily: Breeze default auth pages still reference these
                // until the auth views are moved under resources/views/public in Phase 1.
                'resources/css/app.css',
                'resources/js/app.js',
            ],
            refresh: true,
        }),
    ],
});
