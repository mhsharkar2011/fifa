<template>
    <div v-if="notification.show"
         :class="[
             'fixed top-4 right-4 z-50 p-4 rounded-lg shadow-lg transition-all duration-300',
             notification.type === 'success' ? 'bg-green-500' :
             notification.type === 'error' ? 'bg-red-500' :
             notification.type === 'warning' ? 'bg-yellow-500' : 'bg-blue-500'
         ]">
        <div class="flex items-center space-x-3">
            <span class="text-white text-lg">
                {{ notification.type === 'success' ? '✅' :
                   notification.type === 'error' ? '❌' :
                   notification.type === 'warning' ? '⚠️' : 'ℹ️' }}
            </span>
            <p class="text-white">{{ notification.message }}</p>
            <button @click="closeNotification" class="text-white hover:text-gray-200">
                ✕
            </button>
        </div>
    </div>
</template>

<script>
export default {
    name: 'GlobalNotification',
    props: {
        notification: {
            type: Object,
            required: true
        }
    },
    emits: ['close'],
    setup(props, { emit }) {
        const closeNotification = () => {
            emit('close');
        };

        return {
            closeNotification
        };
    }
}
</script>
