import axios from 'axios';

/**
 * Get CSRF token from meta tag
 */
export const getCsrfToken = () => {
    const token = document.querySelector('meta[name="csrf-token"]');
    return token ? token.getAttribute('content') : '';
};

/**
 * Set CSRF token in axios headers
 */
export const setCsrfToken = () => {
    const token = getCsrfToken();
    if (token) {
        axios.defaults.headers.common['X-CSRF-TOKEN'] = token;
        axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
    }
};

/**
 * CSRF token interceptor for axios
 */
export const csrfInterceptor = (config) => {
    const token = getCsrfToken();
    if (token && config.method !== 'get') {
        config.headers['X-CSRF-TOKEN'] = token;
    }
    return config;
};

export default {
    getCsrfToken,
    setCsrfToken,
    csrfInterceptor
};
