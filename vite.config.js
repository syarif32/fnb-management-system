import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import react from '@vitejs/plugin-react'; // Tambahkan ini
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            // Ubah app.js menjadi app.jsx jika Anda mengganti ekstensinya nanti
            input: ['resources/css/app.css', 'resources/js/app.jsx'], 
            refresh: true,
        }),
        react(), // Aktifkan plugin react di sini
        tailwindcss(),
    ],
});