import { ref } from 'vue';

export const useNotification = () => {
    const notification = ref({
        show: false,
        message: '',
        type: 'success',
        timeout: null
    });

    const showNotification = (message, type = 'success', duration = 3000) => {
        if (notification.value.timeout) {
            clearTimeout(notification.value.timeout);
        }

        notification.value = {
            show: true,
            message,
            type,
            timeout: setTimeout(() => {
                notification.value.show = false;
            }, duration)
        };
    };

    const closeNotification = () => {
        if (notification.value.timeout) {
            clearTimeout(notification.value.timeout);
        }
        notification.value.show = false;
    };

    return {
        notification,
        showNotification,
        closeNotification
    };
};
