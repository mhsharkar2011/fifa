import axios from 'axios';

/**
 * Refresh CSRF token
 */
export const refreshCsrfToken = async () => {
    try {
        const response = await axios.get('/csrf-token');
        const newToken = response.data.csrf_token;

        // Update meta tag
        let metaTag = document.querySelector('meta[name="csrf-token"]');
        if (metaTag) {
            metaTag.setAttribute('content', newToken);
        } else {
            metaTag = document.createElement('meta');
            metaTag.name = 'csrf-token';
            metaTag.content = newToken;
            document.head.appendChild(metaTag);
        }

        // Update axios default header
        axios.defaults.headers.common['X-CSRF-TOKEN'] = newToken;

        return newToken;
    } catch (error) {
        console.error('Failed to refresh CSRF token:', error);
        return null;
    }
};

/**
 * Auto-refresh CSRF token periodically (every 30 minutes)
 */
export const autoRefreshCsrf = () => {
    // Refresh every 30 minutes
    setInterval(async () => {
        await refreshCsrfToken();
    }, 30 * 60 * 1000);
};

export default {
    refreshCsrfToken,
    autoRefreshCsrf
};
