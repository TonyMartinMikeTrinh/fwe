import { defineConfig } from 'vite'
import react from '@vitejs/plugin-react'

// https://vite.dev/config/
// Der Proxy verteilt /api-Anfragen im Dev-Modus auf die einzelnen Microservices
// (je Service ein eigener Port). Reihenfolge: spezifische Domänen zuerst,
// /api (Gateway: services, generate-ui, ui-config) als Fallback zuletzt.
export default defineConfig({
  plugins: [react()],
  // Relative Asset-Pfade -> der Build läuft in jedem Unterordner,
  // egal wohin er per SFTP hochgeladen wird.
  base: './',
  server: {
    proxy: {
      '/api/flugtreffen': 'http://localhost:8081',
      '/api/nachrichten': 'http://localhost:8082',
      '/api/personen':    'http://localhost:8083',
      '/api/umsaetze':    'http://localhost:8084',
      '/api':             'http://localhost:8080',
    },
  },
})
