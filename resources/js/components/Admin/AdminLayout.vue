<template>
    <div class="min-h-screen bg-gray-100">
        <!-- Notification -->
        <div v-if="notification.show"
             :class="[
                 'fixed top-4 right-4 z-50 p-4 rounded-lg shadow-lg transition-all duration-300',
                 notification.type === 'success' ? 'bg-green-500' :
                 notification.type === 'error' ? 'bg-red-500' : 'bg-blue-500'
             ]">
            <div class="flex items-center space-x-3">
                <span class="text-white text-lg">
                    {{ notification.type === 'success' ? '✅' :
                       notification.type === 'error' ? '❌' : 'ℹ️' }}
                </span>
                <p class="text-white">{{ notification.message }}</p>
                <button @click="notification.show = false" class="text-white hover:text-gray-200">
                    ✕
                </button>
            </div>
        </div>

        <!-- Sidebar -->
        <aside class="fixed inset-y-0 left-0 z-40 w-64 bg-gradient-to-b from-[#1a2b4c] to-[#2c3e66] transform transition-transform duration-300 ease-in-out"
               :class="{'translate-x-0': sidebarOpen, '-translate-x-full': !sidebarOpen}">
            <div class="flex flex-col h-full">
                <!-- Logo -->
                <div class="flex items-center justify-center h-16 border-b border-blue-800">
                    <span class="text-2xl mr-2">⚽</span>
                    <span class="text-white font-bold text-lg">FIFA 2026 Admin</span>
                </div>

                <!-- Navigation -->
                <nav class="flex-1 px-4 py-6 space-y-2">
                    <router-link to="/admin/dashboard" class="nav-item" active-class="bg-blue-800">
                        <span class="text-xl mr-3">📊</span>
                        Dashboard
                    </router-link>
                    <router-link to="/admin/teams" class="nav-item" active-class="bg-blue-800">
                        <span class="text-xl mr-3">🏆</span>
                        Teams
                    </router-link>
                    <router-link to="/admin/stadiums" class="nav-item" active-class="bg-blue-800">
                        <span class="text-xl mr-3">🏟️</span>
                        Stadiums
                    </router-link>
                    <router-link to="/admin/matches" class="nav-item" active-class="bg-blue-800">
                        <span class="text-xl mr-3">⚽</span>
                        Matches
                    </router-link>
                </nav>

                <!-- Logout Button -->
                <div class="p-4 border-t border-blue-800">
                    <button @click="logout" class="nav-item w-full text-left hover:bg-red-600">
                        <span class="text-xl mr-3">🚪</span>
                        Logout
                    </button>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="transition-all duration-300" :class="{'ml-64': sidebarOpen, 'ml-0': !sidebarOpen}">
            <!-- Top Bar -->
            <nav class="bg-white shadow-sm">
                <div class="px-4 py-3 flex justify-between items-center">
                    <button @click="toggleSidebar" class="p-2 rounded-lg hover:bg-gray-100">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>

                    <div class="flex items-center space-x-4">
                        <span class="text-gray-600">{{ currentDateTime }}</span>
                        <div class="flex items-center space-x-2">
                            <div class="w-8 h-8 bg-gradient-to-r from-[#1a2b4c] to-[#2c3e66] rounded-full flex items-center justify-center text-white">
                                {{ userInitial }}
                            </div>
                            <span class="text-gray-700">{{ userName }}</span>
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Page Content -->
            <div class="p-6">
                <router-view />
            </div>
        </div>
    </div>
</template>

<script>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { useRouter } from 'vue-router';
import axios from 'axios';

export default {
    name: 'AdminLayout',
    setup() {
        const router = useRouter();
        const sidebarOpen = ref(true);
        const currentTime = ref(new Date());
        let timer;

        const notification = ref({ show: false, message: '', type: 'success' });
        const userName = localStorage.getItem('admin_name') || 'Admin User';
        const userInitial = computed(() => userName.charAt(0));

        const currentDateTime = computed(() => {
            return currentTime.value.toLocaleString('en-US', {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });
        });

        const toggleSidebar = () => {
            sidebarOpen.value = !sidebarOpen.value;
            localStorage.setItem('sidebarOpen', sidebarOpen.value);
        };

        const logout = async () => {
            if (confirm('Are you sure you want to logout?')) {
                try {
                    await axios.post('/admin/logout');
                    localStorage.removeItem('admin_token');
                    localStorage.removeItem('admin_name');
                    router.push('/admin/login');
                } catch (error) {
                    console.error('Logout error:', error);
                }
            }
        };

        onMounted(() => {
            const savedState = localStorage.getItem('sidebarOpen');
            if (savedState !== null) {
                sidebarOpen.value = savedState === 'true';
            }
            timer = setInterval(() => {
                currentTime.value = new Date();
            }, 1000);
        });

        onUnmounted(() => {
            if (timer) clearInterval(timer);
        });

        return {
            sidebarOpen,
            currentDateTime,
            userName,
            userInitial,
            notification,
            toggleSidebar,
            logout
        };
    }
}
</script>

<style scoped>
.nav-item {
    @apply flex items-center px-4 py-3 text-gray-300 rounded-lg transition-colors duration-200 hover:bg-blue-800;
}
</style>
