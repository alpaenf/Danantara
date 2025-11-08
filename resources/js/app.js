import './bootstrap';
import { createApp } from 'vue';
import { createPinia } from 'pinia';
import router from './router';
import i18n from './i18n';
import App from './App.vue';

// AOS (Animate On Scroll)
import AOS from 'aos';
import 'aos/dist/aos.css';

// Leaflet CSS
import 'leaflet/dist/leaflet.css';

const app = createApp(App);
const pinia = createPinia();

app.use(pinia);
app.use(router);
app.use(i18n);

// Initialize AOS
AOS.init({
    duration: 800,
    easing: 'ease-in-out',
    once: true,
    offset: 100,
});

app.mount('#app');
