import { defineConfig } from "vite";
import react from "@vitejs/plugin-react";

export default defineConfig({
  plugins: [react()],
  define: {
    "process.env.NODE_ENV": JSON.stringify("production")
  },
  build: {
    outDir: "build",
    emptyOutDir: true,
    // Library mode: bundle everything (including React) into one IIFE file
    lib: {
      entry: "src/index.jsx",
      name: "WpBalikovna",
      formats: ["iife"],
      fileName: () => "balikovna-frontend.js"
    }
  }
});
