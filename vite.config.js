import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/css/layout.css',
                'resources/css/pages/home.css',
                'resources/css/pages/college-show.css',
                'resources/css/pages/college-index.css',
                'resources/css/pages/about.css',
                'resources/css/pages/contact.css',
                'resources/js/app.js',
                'resources/js/layout.js',
                'resources/js/pages/home.js',
                'resources/js/pages/college-show.js',
                'resources/js/pages/college-index.js',
                'resources/js/pages/contact.js',
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
