import { defineConfig } from 'vite';

export default defineConfig({
  server: {
    // Configure Vite to run on a specific port for dev
    host: 'localhost',
    port: 5173,
    strictPort: true,
  },
  build: {
    // Output assets in public/build
    outDir: 'public/build',
    emptyOutDir: true,
    manifest: true,
    rollupOptions: {
      // The entry points for Vite
      input: 'resources/js/app.js',
    },
  },
});
