import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/css/filament/admin/theme.css',
                'resources/js/app.js',
            ],
            refresh: true,
            fonts: [
                bunny('Manrope', {
                    weights: [400, 500, 600],
                    variable: '--font-sans',
                }),
                bunny('Bodoni Moda', {
                    weights: [400, 500, 600],
                    styles: ['normal', 'italic'],
                    variable: '--font-serif',
                }),
            ],
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
