import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',

                'resources/css/login.css',
                'resources/js/login.js',

                'resources/css/register.css',
                'resources/js/register.js',

                'resources/css/forgot-password.css',
                'resources/js/forgot-password.js',

                'resources/css/welcome.css',

                'resources/css/chat.css',
                'resources/js/chat-main.js',
            ],
            refresh: true,
        }),
    ],
});