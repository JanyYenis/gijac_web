import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { viteStaticCopy } from 'vite-plugin-static-copy';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/sass/app.scss',
                'resources/css/style.css',
                'resources/css/servicios.css',
                'resources/css/nosotros.css',
                'resources/css/login.css',

                'resources/js/app.js',
                'resources/js/neural.js',
                'resources/js/main.js',
                'resources/js/discover.js',
                'resources/js/servicios.js',
                'resources/js/nosotros.js',
                'resources/js/login.js',
            ],
            refresh: true,
        }),
        viteStaticCopy({
            targets: [
                {
                    src: 'resources/img/*',
                    dest: 'img'
                },
                {
                    src: 'resources/archivos/*',
                    dest: 'archivos'
                }
            ]
        })
    ],
});
