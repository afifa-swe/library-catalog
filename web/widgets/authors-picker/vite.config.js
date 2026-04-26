import { defineConfig } from 'vite'
import vue from '@vitejs/plugin-vue'

export default defineConfig({
  plugins: [vue()],
  build: {
    lib: {
      entry: 'src/main.js',
      formats: ['iife'],
      name: 'AuthorsPicker',
      fileName: () => 'authors-picker.js',
      cssFileName: 'authors-picker',
    },
    outDir: 'dist',
    emptyOutDir: true,
    cssCodeSplit: false,
  },
})
