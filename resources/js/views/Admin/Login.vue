<template>
    <div class="min-h-screen bg-gradient-to-r from-[#1a2b4c] to-[#2c3e66] flex items-center justify-center">
        <div class="bg-white rounded-lg shadow-xl p-8 w-full max-w-md">
            <div class="text-center mb-8">
                <div class="text-6xl mb-4 animate-bounce">⚽</div>
                <h1 class="text-3xl font-bold text-gray-800">Admin Panel</h1>
                <p class="text-gray-600">FIFA World Cup 2026</p>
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

            <div class="mt-4 text-center text-sm text-gray-500">
                <p>Demo credentials: admin@fifa2026.com / password</p>
            </div>
        </div>
    </div>
</template>

<script>
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import axios from 'axios';
import Swal from 'sweetalert2';

export default {
    name: 'AdminLogin',
    setup() {
        const router = useRouter();
        const loading = ref(false);
        const form = ref({
            email: '',
            password: ''
        });

        const handleLogin = async () => {
            loading.value = true;
            try {
                const response = await axios.post('/admin/login', form.value);
                if (response.data.success) {
                    localStorage.setItem('admin_token', response.data.token);
                    localStorage.setItem('admin_name', response.data.user.name);
                    router.push('/admin/dashboard');
                    Swal.fire('Success!', 'Login successful', 'success');
                }
            } catch (error) {
                Swal.fire('Error!', error.response?.data?.message || 'Login failed', 'error');
            } finally {
                loading.value = false;
            }
        };

        return {
            form,
            loading,
            handleLogin
        };
    }
}
</script>
