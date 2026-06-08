import './bootstrap';
import '../css/app.css';

import { createApp } from 'vue';
import { createPinia } from 'pinia';
import router from './router';
import App from './App.vue';
// Import modul PWA
import { registerSW } from 'virtual:pwa-register';
import { useAuthStore } from './stores/auth';

// Register Service Worker untuk PWA
// intervalMS mengecek update setiap 1 jam (opsional)
const intervalMS = 60 * 60 * 1000;
const updateSW = registerSW({
  onRegisteredSW(swUrl, r) {
    r && setInterval(async () => {
      if (!(!r.installing && navigator.serviceWorker.controller)) return;
      await r.update();
    }, intervalMS);
  }
});

const app = createApp(App);
const pinia = createPinia();

app.use(pinia);
app.use(router);

// Cek status autentikasi sebelum me-mount aplikasi
const authStore = useAuthStore();
authStore.checkAuth().then(() => {
    app.mount('#app');
});