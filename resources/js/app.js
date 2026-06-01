import { createApp } from 'vue';
import router from './router';
import App from './App.vue';
import '../css/app.css';

// Import axios
import axios from 'axios';

// Configure axios defaults
axios.defaults.baseURL = '/';
axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

// Add token to requests
axios.interceptors.request.use(config => {
    const token = localStorage.getItem('admin_token');
    if (token) {
        config.headers.Authorization = `Bearer ${token}`;
    }
    return config;
});

const app = createApp(App);
app.use(router);
app.mount('#app');
