import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 
                'resources/js/app.js',
                'resources/js/three-scenes.js',
                'resources/js/quiz-forceclose.js',
                'resources/js/mahasiswa-quiz-protection.js',

            ],
            refresh: true,
            
        }),
        tailwindcss(),
    ],
});
