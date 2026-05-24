import { defineConfig } from 'vite';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
  base: './',
  plugins: [
    tailwindcss()
  ],
  build: {
    manifest: 'manifest.json',
    outDir: 'assets/dist',
    emptyOutDir: false,
    rollupOptions: {
      input: {
        app: 'assets/src/js/app.js',
        'customizer-preview': 'assets/src/js/customizer-preview.js',
        style: 'assets/src/css/app.css'
      },
      output: {
        entryFileNames: 'js/[name].js',
        assetFileNames: (assetInfo) => {
          if (assetInfo.name && assetInfo.name.endsWith('.css')) {
            return 'css/[name][extname]';
          }

          return 'assets/[name][extname]';
        }
      }
    }
  }
});
