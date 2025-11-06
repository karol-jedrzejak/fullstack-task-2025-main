import { defineConfig } from "vite";
import vue from "@vitejs/plugin-vue";
import tailwindcss from '@tailwindcss/vite'
import fs from 'fs'

export default () => {
  return defineConfig({
    server: {
      host: '0.0.0.0',
      port: 3000,
      strictPort: true,
      https: {
        key: fs.readFileSync('./sssl_key/vite.key'),
        cert: fs.readFileSync('./sssl_key/vite.crt'),
      }, 
    },
    build: {
      outDir: "./public",
    },
    base: "/app/",
    plugins: [
      vue(),
      tailwindcss()
    ],
  });
};
