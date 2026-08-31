import { defineConfig } from 'vite';

// Build para assets/dist com manifest, consumido pelo WordPress (inc/enqueue.php).
export default defineConfig({
  base: '/wp-content/themes/uro-centro/assets/dist/',
  build: {
    outDir: 'assets/dist',
    emptyOutDir: true,
    manifest: true,
    rollupOptions: {
      input: 'assets/src/main.js',
    },
  },
  server: {
    host: 'localhost',
    port: 5173,
    strictPort: true,
    origin: 'http://localhost:5173',
    cors: true,
  },
});
