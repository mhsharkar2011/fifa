<template>
    <div>
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold">Teams Management</h1>
            <button @click="openTeamModal"
                    class="bg-[#e74c3c] text-white px-4 py-2 rounded-lg hover:bg-red-600 transition transform hover:scale-105">
                + Add New Team
            </button>
        </div>

        <!-- Notification Toast -->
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

        <!-- Loading State -->
        <div v-if="loading" class="text-center py-8">
            <div class="inline-block animate-spin rounded-full h-12 w-12 border-b-2 border-[#e74c3c]"></div>
            <p class="mt-4 text-gray-600">Loading teams...</p>
        </div>

        <!-- Teams Table -->
        <div v-else class="bg-white rounded-lg shadow overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Flag</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Team</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Group</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">FIFA Rank</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">P</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">W</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">D</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">L</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Pts</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <tr v-for="team in teams" :key="team.id" class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 text-2xl text-center">{{ team.flag_emoji }}</td>
                            <td class="px-6 py-4 font-semibold text-gray-900">{{ team.name }}</td>
                            <td class="px-6 py-4">
                                <span v-if="team.group_name" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                    Group {{ team.group_name }}
                                </span>
                                <span v-else class="text-gray-400">-</span>
                            </td>
                            <td class="px-6 py-4">{{ team.fifa_ranking || '-' }}</td>
                            <td class="px-6 py-4 text-center font-medium">{{ team.played || 0 }}</td>
                            <td class="px-6 py-4 text-center text-green-600 font-medium">{{ team.won || 0 }}</td>
                            <td class="px-6 py-4 text-center text-yellow-600 font-medium">{{ team.drawn || 0 }}</td>
                            <td class="px-6 py-4 text-center text-red-600 font-medium">{{ team.lost || 0 }}</td>
                            <td class="px-6 py-4 text-center font-bold text-lg">{{ team.points || 0 }}</td>
                            <td class="px-6 py-4 text-center">
                                <button @click="editTeam(team)"
                                        class="text-blue-600 hover:text-blue-900 mr-3 transition">
                                    ✏️ Edit
                                </button>
                                <button @click="confirmDelete(team.id, team.name)"
                                        class="text-red-600 hover:text-red-900 transition">
                                    🗑️ Delete
                                </button>
                            </td>
                        </tr>
                        <tr v-if="teams.length === 0">
                            <td colspan="10" class="px-6 py-8 text-center text-gray-500">
                                No teams found. Click "Add New Team" to create one.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Confirmation Modal -->
        <div v-if="showConfirmModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50" @click.self="showConfirmModal = false">
            <div class="bg-white rounded-lg p-6 w-full max-w-md transform transition-all">
                <div class="text-center">
                    <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100 mb-4">
                        <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                    <h2 class="text-2xl font-bold mb-4">Confirm Delete</h2>
                    <p class="mb-6 text-gray-600">Are you sure you want to delete <strong class="text-red-600">{{ teamNameToDelete }}</strong>? This action cannot be undone.</p>
                    <div class="flex justify-end space-x-3">
                        <button @click="showConfirmModal = false"
                                class="px-4 py-2 border rounded-lg hover:bg-gray-50 transition">
                            Cancel
                        </button>
                        <button @click="deleteTeam" :disabled="deleting"
                                class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition disabled:opacity-50">
                            {{ deleting ? 'Deleting...' : 'Delete' }}
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Team Modal -->
        <div v-if="showModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50" @click.self="closeModal">
            <div class="bg-white rounded-lg p-6 w-full max-w-md max-h-screen overflow-y-auto transform transition-all">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-2xl font-bold">{{ modalTitle }}</h2>
                    <button @click="closeModal" class="text-gray-400 hover:text-gray-600 text-2xl">&times;</button>
                </div>

                <form @submit.prevent="saveTeam">
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Team Name *</label>
                        <input type="text" v-model="form.name" required
                               class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#e74c3c] focus:border-transparent"
                               placeholder="e.g., Brazil">
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Country Code (3 letters) *</label>
                        <input type="text" v-model="form.country_code" maxlength="3" required
                               class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#e74c3c] focus:border-transparent uppercase"
                               placeholder="e.g., BRA">
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Flag Emoji *</label>
                        <input type="text" v-model="form.flag_emoji" required
                               class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#e74c3c] focus:border-transparent"
                               placeholder="e.g., 🇧🇷">
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Group (A-H)</label>
                        <input type="text" v-model="form.group_name" maxlength="1"
                               class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#e74c3c] focus:border-transparent uppercase"
                               placeholder="e.g., A">
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">FIFA Ranking</label>
                        <input type="number" v-model="form.fifa_ranking"
                               class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#e74c3c] focus:border-transparent"
                               placeholder="e.g., 1">
                    </div>

                    <div class="flex justify-end space-x-3">
                        <button type="button" @click="closeModal"
                                class="px-4 py-2 border rounded-lg hover:bg-gray-50 transition">
                            Cancel
                        </button>
                        <button type="submit" :disabled="saving"
                                class="px-4 py-2 bg-[#e74c3c] text-white rounded-lg hover:bg-red-600 transition disabled:opacity-50">
                            {{ saving ? 'Saving...' : 'Save Team' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>

<script>
import { ref, computed, onMounted } from 'vue';
import axios from 'axios';

export default {
    name: 'AdminTeams',
    setup() {
        const teams = ref([]);
        const showModal = ref(false);
        const showConfirmModal = ref(false);
        const editingTeam = ref(null);
        const teamIdToDelete = ref(null);
        const teamNameToDelete = ref('');
        const loading = ref(false);
        const saving = ref(false);
        const deleting = ref(false);

        const notification = ref({
            show: false,
            message: '',
            type: 'success'
        });

        const form = ref({
            id: null,
            name: '',
            country_code: '',
            flag_emoji: '',
            group_name: '',
            fifa_ranking: ''
        });

        const modalTitle = computed(() => editingTeam.value ? 'Edit Team' : 'Add New Team');

        const showNotification = (message, type = 'success') => {
            notification.value = { show: true, message, type };
            setTimeout(() => {
                notification.value.show = false;
            }, 3000);
        };

        const getAuthToken = () => {
            const token = localStorage.getItem('admin_token');
            if (!token) {
                showNotification('No authentication token found. Please login again.', 'error');
                setTimeout(() => {
                    window.location.href = '/admin/login';
                }, 2000);
                return null;
            }
            return token;
        };

        const fetchTeams = async () => {
            loading.value = true;
            try {
                const token = getAuthToken();
                if (!token) return;

                const response = await axios.get('/api/admin/teams', {
                    headers: {
                        'Authorization': `Bearer ${token}`,
                        'Accept': 'application/json'
                    }
                });
                teams.value = response.data;
                console.log('Teams loaded:', teams.value.length);
            } catch (error) {
                console.error('Error fetching teams:', error);
                const errorMsg = error.response?.data?.message || error.message;
                showNotification('Failed to load teams: ' + errorMsg, 'error');
            } finally {
                loading.value = false;
            }
        };

        const openTeamModal = () => {
            editingTeam.value = null;
            form.value = {
                id: null,
                name: '',
                country_code: '',
                flag_emoji: '',
                group_name: '',
                fifa_ranking: ''
            };
            showModal.value = true;
        };

        const editTeam = (team) => {
            console.log('Editing team:', team);
            editingTeam.value = team;
            form.value = {
                id: team.id,
                name: team.name,
                country_code: team.country_code,
                flag_emoji: team.flag_emoji,
                group_name: team.group_name,
                fifa_ranking: team.fifa_ranking
            };
            showModal.value = true;
        };

        const saveTeam = async () => {
            saving.value = true;
            try {
                const token = getAuthToken();
                if (!token) return;

                const config = {
                    headers: {
                        'Authorization': `Bearer ${token}`,
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    }
                };

                let response;
                if (form.value.id) {
                    response = await axios.put(`/api/admin/teams/${form.value.id}`, form.value, config);
                    showNotification('Team updated successfully!', 'success');
                } else {
                    response = await axios.post('/api/admin/teams', form.value, config);
                    showNotification('Team created successfully!', 'success');
                }

                console.log('Save response:', response.data);
                closeModal();
                await fetchTeams();
            } catch (error) {
                console.error('Error saving team:', error);
                let errorMsg = 'Failed to save team';

                if (error.response) {
                    if (error.response.status === 422) {
                        const errors = error.response.data.errors;
                        errorMsg = Object.values(errors).flat().join(', ');
                    } else if (error.response.status === 401) {
                        errorMsg = 'Session expired. Please login again.';
                        setTimeout(() => {
                            window.location.href = '/admin/login';
                        }, 2000);
                    } else if (error.response.data?.message) {
                        errorMsg = error.response.data.message;
                    }
                } else if (error.message) {
                    errorMsg = error.message;
                }

                showNotification(errorMsg, 'error');
            } finally {
                saving.value = false;
            }
        };

        const confirmDelete = (id, name) => {
            console.log('Confirm delete for team ID:', id, 'Name:', name);
            if (!id) {
                showNotification('Invalid team ID', 'error');
                return;
            }
            teamIdToDelete.value = id;
            teamNameToDelete.value = name;
            showConfirmModal.value = true;
        };

        const deleteTeam = async () => {
            if (!teamIdToDelete.value) {
                showNotification('Invalid team ID', 'error');
                return;
            }

            deleting.value = true;
            try {
                const token = getAuthToken();
                if (!token) return;

                const teamId = teamIdToDelete.value;
                console.log('Deleting team with ID:', teamId);

                const response = await axios.delete(`/api/admin/teams/${teamId}`, {
                    headers: {
                        'Authorization': `Bearer ${token}`,
                        'Accept': 'application/json'
                    }
                });

                console.log('Delete response:', response.data);

                if (response.data.success) {
                    showNotification('Team deleted successfully!', 'success');
                    showConfirmModal.value = false;
                    teamIdToDelete.value = null;
                    teamNameToDelete.value = '';
                    await fetchTeams();
                } else {
                    showNotification(response.data.message || 'Failed to delete team', 'error');
                }
            } catch (error) {
                console.error('Error deleting team:', error);
                let errorMsg = 'Failed to delete team';

                if (error.response) {
                    console.error('Response status:', error.response.status);
                    console.error('Response data:', error.response.data);

                    if (error.response.status === 405) {
                        errorMsg = 'DELETE method not allowed. Please check API routes.';
                    } else if (error.response.status === 404) {
                        errorMsg = 'Team not found. It may have been already deleted.';
                    } else if (error.response.data?.message) {
                        errorMsg = error.response.data.message;
                    }
                } else if (error.message) {
                    errorMsg = error.message;
                }

                showNotification(errorMsg, 'error');
            } finally {
                deleting.value = false;
            }
        };

        const closeModal = () => {
            showModal.value = false;
            editingTeam.value = null;
            form.value = {
                id: null,
                name: '',
                country_code: '',
                flag_emoji: '',
                group_name: '',
                fifa_ranking: ''
            };
        };

        onMounted(() => {
            fetchTeams();
        });

        return {
            teams,
            showModal,
            showConfirmModal,
            form,
            modalTitle,
            teamIdToDelete,
            teamNameToDelete,
            loading,
            saving,
            deleting,
            notification,
            openTeamModal,
            editTeam,
            saveTeam,
            confirmDelete,
            deleteTeam,
            closeModal
        };
    }
}
</script>

<style scoped>
@keyframes slideIn {
    from {
        transform: translateY(-100%);
        opacity: 0;
    }
    to {
        transform: translateY(0);
        opacity: 1;
    }
}

.fixed {
    animation: slideIn 0.3s ease-out;
}

tr:hover td {
    background-color: #f9fafb;
}

@keyframes spin {
    to {
        transform: rotate(360deg);
    }
}

.animate-spin {
    animation: spin 1s linear infinite;
}
</style>
