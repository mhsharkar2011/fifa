import { createApp } from 'vue';
import { createPinia } from 'pinia';
import router from './router';
import App from './App.vue';
import '../css/app.css';
import axiosInstance from './config/axios';
import { autoRefreshCsrf, refreshCsrfToken } from './helpers/refreshCsrf';

// Make axios available globally
window.axios = axiosInstance;

// Initialize CSRF protection
const initializeCsrf = async () => {
    // Get initial CSRF token
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    if (!csrfToken) {
        await refreshCsrfToken();
    } else {
        axiosInstance.defaults.headers.common['X-CSRF-TOKEN'] = csrfToken;
    }

    // Auto-refresh CSRF token
    autoRefreshCsrf();
};

// Set default axios headers
const token = localStorage.getItem('admin_token');
if (token) {
    axiosInstance.defaults.headers.common['Authorization'] = `Bearer ${token}`;
}

// Initialize CSRF
initializeCsrf();

const app = createApp(App);
const pinia = createPinia();

app.use(pinia);
app.use(router);
app.mount('#app');
