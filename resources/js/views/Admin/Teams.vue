<template>
    <div>
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold">Teams Management</h1>
            <button @click="openTeamModal"
                    class="bg-[#e74c3c] text-white px-4 py-2 rounded-lg hover:bg-red-600 transition">
                + Add New Team
            </button>
        </div>

        <!-- Loading State -->
        <div v-if="loading" class="text-center py-8">
            <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-[#e74c3c]"></div>
            <p class="mt-2">Loading...</p>
        </div>

        <!-- Teams Table -->
        <div v-else class="bg-white rounded-lg shadow overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Flag</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Team</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Group</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">FIFA Rank</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">P</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">W</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">D</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">L</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pts</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <tr v-for="team in teams" :key="team.id">
                            <td class="px-6 py-4 text-2xl">{{ team.flag_emoji }}</td>
                            <td class="px-6 py-4 font-medium">{{ team.name }}</td>
                            <td class="px-6 py-4">{{ team.group_name || '-' }}</td>
                            <td class="px-6 py-4">{{ team.fifa_ranking || '-' }}</td>
                            <td class="px-6 py-4">{{ team.played }}</td>
                            <td class="px-6 py-4">{{ team.won }}</td>
                            <td class="px-6 py-4">{{ team.drawn }}</td>
                            <td class="px-6 py-4">{{ team.lost }}</td>
                            <td class="px-6 py-4 font-bold">{{ team.points }}</td>
                            <td class="px-6 py-4">
                                <button @click="editTeam(team)" class="text-blue-600 hover:text-blue-900 mr-3">
                                    Edit
                                </button>
                                <button @click="confirmDelete(team)" class="text-red-600 hover:text-red-900">
                                    Delete
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Confirmation Modal -->
        <div v-if="showConfirmModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
            <div class="bg-white rounded-lg p-6 w-full max-w-md">
                <h2 class="text-2xl font-bold mb-4">Confirm Delete</h2>
                <p class="mb-6">Are you sure you want to delete <strong>{{ teamToDelete?.name }}</strong>?</p>
                <div class="flex justify-end space-x-3">
                    <button @click="showConfirmModal = false"
                            class="px-4 py-2 border rounded-lg hover:bg-gray-50">
                        Cancel
                    </button>
                    <button @click="deleteTeam" :disabled="deleting"
                            class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                        {{ deleting ? 'Deleting...' : 'Delete' }}
                    </button>
                </div>
            </div>
        </div>

        <!-- Team Modal -->
        <div v-if="showModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
            <div class="bg-white rounded-lg p-6 w-full max-w-md max-h-screen overflow-y-auto">
                <h2 class="text-2xl font-bold mb-4">{{ modalTitle }}</h2>
                <form @submit.prevent="saveTeam">
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-2">Team Name</label>
                        <input type="text" v-model="form.name" required
                               class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:border-[#e74c3c]">
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-2">Country Code (3 letters)</label>
                        <input type="text" v-model="form.country_code" maxlength="3" required
                               class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:border-[#e74c3c]">
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-2">Flag Emoji</label>
                        <input type="text" v-model="form.flag_emoji" placeholder="🇺🇸" required
                               class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:border-[#e74c3c]">
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-2">Group (A-H)</label>
                        <input type="text" v-model="form.group_name" maxlength="1"
                               class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:border-[#e74c3c]">
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-2">FIFA Ranking</label>
                        <input type="text" v-model="form.fifa_ranking"
                               class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:border-[#e74c3c]">
                    </div>
                    <div class="flex justify-end space-x-3">
                        <button type="button" @click="closeModal"
                                class="px-4 py-2 border rounded-lg hover:bg-gray-50">
                            Cancel
                        </button>
                        <button type="submit" :disabled="saving"
                                class="px-4 py-2 bg-[#e74c3c] text-white rounded-lg hover:bg-red-600 disabled:opacity-50">
                            {{ saving ? 'Saving...' : 'Save' }}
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
        const teamToDelete = ref(null);
        const loading = ref(false);
        const saving = ref(false);
        const deleting = ref(false);

        const form = ref({
            name: '',
            country_code: '',
            flag_emoji: '',
            group_name: '',
            fifa_ranking: ''
        });

        const modalTitle = computed(() => editingTeam.value ? 'Edit Team' : 'Add New Team');

        const getAuthToken = () => {
            return localStorage.getItem('admin_token');
        };

        const fetchTeams = async () => {
            loading.value = true;
            try {
                const token = getAuthToken();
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
                alert('Failed to load teams: ' + (error.response?.data?.message || error.message));
            } finally {
                loading.value = false;
            }
        };

        const openTeamModal = () => {
            editingTeam.value = null;
            form.value = {
                name: '',
                country_code: '',
                flag_emoji: '',
                group_name: '',
                fifa_ranking: ''
            };
            showModal.value = true;
        };

        const editTeam = (team) => {
            editingTeam.value = team;
            form.value = { ...team };
            showModal.value = true;
        };

        const saveTeam = async () => {
            saving.value = true;
            try {
                const token = getAuthToken();
                const config = {
                    headers: {
                        'Authorization': `Bearer ${token}`,
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    }
                };

                let response;
                if (editingTeam.value) {
                    response = await axios.put(`/api/admin/teams/${editingTeam.value.id}`, form.value, config);
                    alert('Team updated successfully!');
                } else {
                    response = await axios.post('/api/admin/teams', form.value, config);
                    alert('Team created successfully!');
                }

                console.log('Save response:', response.data);
                closeModal();
                await fetchTeams();

            } catch (error) {
                console.error('Error saving team:', error);
                let errorMsg = 'Failed to save team';
                if (error.response?.data?.message) {
                    errorMsg = error.response.data.message;
                } else if (error.response?.data?.errors) {
                    errorMsg = Object.values(error.response.data.errors).flat().join(', ');
                }
                alert(errorMsg);
            } finally {
                saving.value = false;
            }
        };

        const confirmDelete = (team) => {
            teamToDelete.value = team;
            showConfirmModal.value = true;
        };

        const deleteTeam = async () => {
            deleting.value = true;
            try {
                const token = getAuthToken();
                await axios.delete(`/api/admin/teams/${teamToDelete.value.id}`, {
                    headers: {
                        'Authorization': `Bearer ${token}`,
                        'Accept': 'application/json'
                    }
                });

                alert('Team deleted successfully!');
                showConfirmModal.value = false;
                await fetchTeams();

            } catch (error) {
                console.error('Error deleting team:', error);
                alert('Failed to delete team: ' + (error.response?.data?.message || error.message));
            } finally {
                deleting.value = false;
            }
        };

        const closeModal = () => {
            showModal.value = false;
            editingTeam.value = null;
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
            teamToDelete,
            loading,
            saving,
            deleting,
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
