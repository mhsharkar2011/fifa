<template>
    <div class="min-h-screen bg-gradient-to-r from-[#1a2b4c] to-[#2c3e66] flex items-center justify-center">
        <div class="bg-white rounded-lg shadow-xl p-8 w-full max-w-md">
            <div class="text-center mb-8">
                <div class="text-6xl mb-4 animate-bounce">⚽</div>
                <h1 class="text-3xl font-bold text-gray-800">Admin Panel</h1>
                <p class="text-gray-600">FIFA World Cup 2026</p>
            </div>

            <div v-if="error" class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                {{ error }}
            </div>

            <div v-if="csrfError" class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded mb-4">
                {{ csrfError }}
                <button @click="refreshPage" class="ml-2 underline">Refresh Page</button>
            </div>

            <form @submit.prevent="handleLogin">
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Email Address</label>
                    <input type="email" v-model="form.email" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#e74c3c]">
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Password</label>
                    <input type="password" v-model="form.password" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#e74c3c]">
                </div>

                <button type="submit" :disabled="loading"
                        class="w-full bg-[#e74c3c] text-white font-bold py-2 px-4 rounded-lg hover:bg-red-600 transition disabled:opacity-50">
                    <span v-if="loading">Logging in...</span>
                    <span v-else>Login</span>
                </button>
            </form>

            <div class="mt-6 text-center text-sm text-gray-500">
                <p class="font-semibold mb-2">Demo Credentials:</p>
                <p>Admin: admin@fifa2026.com / password123</p>
                <p class="mt-1">Editor: editor@fifa2026.com / password123</p>
                <p class="mt-1">Viewer: viewer@fifa2026.com / password123</p>
            </div>
        </div>
    </div>
</template>

<script>
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import axios from 'axios';

export default {
    name: 'AdminLogin',
    setup() {
        const router = useRouter();
        const loading = ref(false);
        const error = ref('');
        const csrfError = ref('');
        const form = ref({
            email: '',
            password: ''
        });

        // Get CSRF token
        const getCsrfToken = () => {
            const tokenElement = document.querySelector('meta[name="csrf-token"]');
            return tokenElement ? tokenElement.getAttribute('content') : '';
        };

        // Refresh page to get new CSRF token
        const refreshPage = () => {
            window.location.reload();
        };

        const handleLogin = async () => {
            loading.value = true;
            error.value = '';
            csrfError.value = '';

            try {
                // Make sure CSRF token is set
                const csrfToken = getCsrfToken();
                if (!csrfToken) {
                    csrfError.value = 'CSRF token not found. Please refresh the page.';
                    loading.value = false;
                    return;
                }

                const response = await axios.post('/admin/login', form.value, {
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    withCredentials: true,
                });

                if (response.data.success) {
                    // Store token and user data
                    localStorage.setItem('admin_token', response.data.token);
                    localStorage.setItem('admin_user', JSON.stringify(response.data.user));
                    localStorage.setItem('admin_name', response.data.user.name);

                    // Set default axios header
                    axios.defaults.headers.common['Authorization'] = `Bearer ${response.data.token}`;

                    // Redirect to dashboard
                    await router.push('/admin/dashboard');
                } else {
                    error.value = response.data.message || 'Login failed';
                }
            } catch (err) {
                console.error('Login error:', err);

                if (err.response?.status === 419) {
                    csrfError.value = 'CSRF token expired. Please refresh the page and try again.';
                } else if (err.response?.status === 401) {
                    error.value = 'Invalid credentials. Please try again.';
                } else {
                    error.value = err.response?.data?.message || 'Login failed. Please try again.';
                }
            } finally {
                loading.value = false;
            }
        };

        return {
            form,
            loading,
            error,
            csrfError,
            handleLogin,
            refreshPage
        };
    }
}
</script>
