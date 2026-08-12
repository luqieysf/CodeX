import { defineConfig, loadEnv } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig(({ mode }) => {
    // Load ASSET_URL from .env so the Laravel plugin bases both the manifest
    // URLs AND the CSS-internal url() references (fonts) at /CodeX/public/build/.
    // This project is served from the project root (not public/), so assets
    // must be addressed via the public subdirectory.
    const env = loadEnv(mode, process.cwd(), '');
    if (env.ASSET_URL) {
        process.env.ASSET_URL = env.ASSET_URL;
    }

    return {
        plugins: [
            laravel({
                input: ['resources/css/app.css', 'resources/js/app.js'],
                refresh: true,
            }),
        ],
    };
});
