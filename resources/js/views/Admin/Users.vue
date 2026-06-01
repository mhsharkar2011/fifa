<template>
    <div>
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold">User Management</h1>
            <button @click="openUserModal"
                    class="bg-[#e74c3c] text-white px-4 py-2 rounded-lg hover:bg-red-600 transition">
                + Add New User
            </button>
        </div>

        <div class="bg-white rounded-lg shadow overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Role</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Created</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <tr v-for="user in users" :key="user.id">
                        <td class="px-6 py-4">{{ user.name }}</td>
                        <td class="px-6 py-4">{{ user.email }}</td>
                        <td class="px-6 py-4">
                            <span :class="getRoleClass(user.role)" class="px-2 py-1 rounded-full text-xs">
                                {{ user.role }}
                            </span>
                        </td>
                        <td class="px-6 py-4">{{ formatDate(user.created_at) }}</td>
                        <td class="px-6 py-4">
                            <button @click="editUser(user)" class="text-blue-600 hover:text-blue-900 mr-3">
                                Edit
                            </button>
                            <button @click="deleteUser(user)" class="text-red-600 hover:text-red-900">
                                Delete
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>

<script>
import { ref, onMounted } from 'vue';
import axios from 'axios';

export default {
    name: 'AdminUsers',
    setup() {
        const users = ref([]);

        const fetchUsers = async () => {
            try {
                const response = await axios.get('/api/admin/users');
                users.value = response.data;
            } catch (error) {
                console.error('Error fetching users:', error);
            }
        };

        const getRoleClass = (role) => {
            const classes = {
                admin: 'bg-red-100 text-red-800',
                editor: 'bg-green-100 text-green-800',
                viewer: 'bg-blue-100 text-blue-800'
            };
            return classes[role] || classes.viewer;
        };

        const formatDate = (date) => {
            return new Date(date).toLocaleDateString();
        };

        onMounted(() => {
            fetchUsers();
        });

        return {
            users,
            getRoleClass,
            formatDate
        };
    }
}
</script>
