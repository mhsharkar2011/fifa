<template>
    <div>
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold">Match Management</h1>
            <button @click="openMatchModal"
                    class="bg-[#e74c3c] text-white px-4 py-2 rounded-lg hover:bg-red-600 transition">
                + Create New Match
            </button>
        </div>

        <!-- Filters -->
        <div class="bg-white rounded-lg shadow p-4 mb-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <select v-model="filters.stage" @change="fetchMatches" class="border rounded-lg px-3 py-2">
                    <option value="">All Stages</option>
                    <option value="Group Stage">Group Stage</option>
                    <option value="Round of 32">Round of 32</option>
                    <option value="Round of 16">Round of 16</option>
                    <option value="Quarter-final">Quarter-final</option>
                    <option value="Semi-final">Semi-final</option>
                    <option value="Final">Final</option>
                </select>

                <select v-model="filters.status" @change="fetchMatches" class="border rounded-lg px-3 py-2">
                    <option value="">All Status</option>
                    <option value="scheduled">Scheduled</option>
                    <option value="live">Live</option>
                    <option value="completed">Completed</option>
                </select>

                <input type="date" v-model="filters.date" @change="fetchMatches"
                       class="border rounded-lg px-3 py-2">

                <button @click="resetFilters" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600">
                    Reset Filters
                </button>
            </div>
        </div>

        <!-- Matches Table -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date & Time</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Home</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Away</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Stadium</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Stage</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Score</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <tr v-for="match in matches" :key="match.id">
                        <td class="px-6 py-4">{{ formatDate(match.match_datetime) }}</td>
                        <td class="px-6 py-4">{{ match.home_team?.flag_emoji }} {{ match.home_team?.name }}</td>
                        <td class="px-6 py-4">{{ match.away_team?.flag_emoji }} {{ match.away_team?.name }}</td>
                        <td class="px-6 py-4">{{ match.stadium?.name }}</td>
                        <td class="px-6 py-4">{{ match.stage }}</td>
                        <td class="px-6 py-4">
                            <div v-if="match.is_played" class="font-bold">
                                {{ match.home_score }} - {{ match.away_score }}
                            </div>
                            <button v-else @click="updateScore(match)"
                                    class="text-green-600 hover:text-green-900">
                                Add Score
                            </button>
                        </td>
                        <td class="px-6 py-4">
                            <button @click="editMatch(match)" class="text-blue-600 hover:text-blue-900 mr-3">
                                Edit
                            </button>
                            <button @click="deleteMatch(match)" class="text-red-600 hover:text-red-900">
                                Delete
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Match Modal -->
        <div v-if="showModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 overflow-y-auto">
            <div class="bg-white rounded-lg p-6 w-full max-w-2xl max-h-screen overflow-y-auto">
                <h2 class="text-2xl font-bold mb-4">{{ modalTitle }}</h2>
                <form @submit.prevent="saveMatch">
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium mb-2">Home Team</label>
                            <select v-model="form.home_team_id" required class="w-full border rounded-lg px-3 py-2">
                                <option value="">Select Team</option>
                                <option v-for="team in allTeams" :key="team.id" :value="team.id">
                                    {{ team.flag_emoji }} {{ team.name }}
                                </option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-2">Away Team</label>
                            <select v-model="form.away_team_id" required class="w-full border rounded-lg px-3 py-2">
                                <option value="">Select Team</option>
                                <option v-for="team in allTeams" :key="team.id" :value="team.id">
                                    {{ team.flag_emoji }} {{ team.name }}
                                </option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-2">Stadium</label>
                        <select v-model="form.stadium_id" required class="w-full border rounded-lg px-3 py-2">
                            <option value="">Select Stadium</option>
                            <option v-for="stadium in allStadiums" :key="stadium.id" :value="stadium.id">
                                {{ stadium.name }}, {{ stadium.city }}
                            </option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-2">Match Date & Time</label>
                        <input type="datetime-local" v-model="form.match_datetime" required
                               class="w-full border rounded-lg px-3 py-2">
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium mb-2">Stage</label>
                            <select v-model="form.stage" required class="w-full border rounded-lg px-3 py-2">
                                <option value="Group Stage">Group Stage</option>
                                <option value="Round of 32">Round of 32</option>
                                <option value="Round of 16">Round of 16</option>
                                <option value="Quarter-final">Quarter-final</option>
                                <option value="Semi-final">Semi-final</option>
                                <option value="Final">Final</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-2">Group (if Group Stage)</label>
                            <input type="text" v-model="form.group_name" maxlength="1"
                                   class="w-full border rounded-lg px-3 py-2">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium mb-2">Home Score</label>
                            <input type="number" v-model="form.home_score" min="0"
                                   class="w-full border rounded-lg px-3 py-2">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-2">Away Score</label>
                            <input type="number" v-model="form.away_score" min="0"
                                   class="w-full border rounded-lg px-3 py-2">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="flex items-center">
                            <input type="checkbox" v-model="form.is_played" class="mr-2">
                            <span class="text-sm font-medium">Match Completed</span>
                        </label>
                    </div>

                    <div class="flex justify-end space-x-3">
                        <button type="button" @click="closeModal"
                                class="px-4 py-2 border rounded-lg hover:bg-gray-50">
                            Cancel
                        </button>
                        <button type="submit"
                                class="px-4 py-2 bg-[#e74c3c] text-white rounded-lg hover:bg-red-600">
                            Save Match
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Score Modal -->
        <div v-if="showScoreModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
            <div class="bg-white rounded-lg p-6 w-full max-w-md">
                <h2 class="text-2xl font-bold mb-4">Update Score</h2>
                <form @submit.prevent="saveScore">
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-2">{{ selectedMatch?.home_team?.name }} Score</label>
                        <input type="number" v-model="scoreForm.home_score" min="0" required
                               class="w-full border rounded-lg px-3 py-2">
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-2">{{ selectedMatch?.away_team?.name }} Score</label>
                        <input type="number" v-model="scoreForm.away_score" min="0" required
                               class="w-full border rounded-lg px-3 py-2">
                    </div>
                    <div class="flex justify-end space-x-3">
                        <button type="button" @click="closeScoreModal"
                                class="px-4 py-2 border rounded-lg hover:bg-gray-50">
                            Cancel
                        </button>
                        <button type="submit"
                                class="px-4 py-2 bg-[#e74c3c] text-white rounded-lg hover:bg-red-600">
                            Save Score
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
import Swal from 'sweetalert2';

export default {
    name: 'AdminMatches',
    setup() {
        const matches = ref([]);
        const allTeams = ref([]);
        const allStadiums = ref([]);
        const showModal = ref(false);
        const showScoreModal = ref(false);
        const editingMatch = ref(null);
        const selectedMatch = ref(null);

        const filters = ref({
            stage: '',
            status: '',
            date: ''
        });

        const form = ref({
            home_team_id: '',
            away_team_id: '',
            stadium_id: '',
            match_datetime: '',
            stage: 'Group Stage',
            group_name: '',
            home_score: null,
            away_score: null,
            is_played: false
        });

        const scoreForm = ref({
            home_score: 0,
            away_score: 0
        });

        const modalTitle = computed(() => editingMatch.value ? 'Edit Match' : 'Create New Match');

        const fetchMatches = async () => {
            try {
                const params = new URLSearchParams(filters.value).toString();
                const response = await axios.get(`/api/admin/matches?${params}`);
                matches.value = response.data;
            } catch (error) {
                console.error('Error fetching matches:', error);
            }
        };

        const fetchTeamsAndStadiums = async () => {
            try {
                const [teamsRes, stadiumsRes] = await Promise.all([
                    axios.get('/api/admin/teams'),
                    axios.get('/api/admin/stadiums')
                ]);
                allTeams.value = teamsRes.data;
                allStadiums.value = stadiumsRes.data;
            } catch (error) {
                console.error('Error fetching data:', error);
            }
        };

        const openMatchModal = () => {
            editingMatch.value = null;
            form.value = {
                home_team_id: '',
                away_team_id: '',
                stadium_id: '',
                match_datetime: '',
                stage: 'Group Stage',
                group_name: '',
                home_score: null,
                away_score: null,
                is_played: false
            };
            showModal.value = true;
        };

        const editMatch = (match) => {
            editingMatch.value = match;
            form.value = {
                ...match,
                match_datetime: match.match_datetime.slice(0, 16)
            };
            showModal.value = true;
        };

        const saveMatch = async () => {
            try {
                if (editingMatch.value) {
                    await axios.put(`/api/admin/matches/${editingMatch.value.id}`, form.value);
                    Swal.fire('Success!', 'Match updated successfully', 'success');
                } else {
                    await axios.post('/api/admin/matches', form.value);
                    Swal.fire('Success!', 'Match created successfully', 'success');
                }
                closeModal();
                fetchMatches();
            } catch (error) {
                Swal.fire('Error!', 'Failed to save match', 'error');
            }
        };

        const updateScore = (match) => {
            selectedMatch.value = match;
            scoreForm.value = {
                home_score: match.home_score || 0,
                away_score: match.away_score || 0
            };
            showScoreModal.value = true;
        };

        const saveScore = async () => {
            try {
                await axios.put(`/api/admin/matches/${selectedMatch.value.id}`, {
                    ...selectedMatch.value,
                    home_score: scoreForm.value.home_score,
                    away_score: scoreForm.value.away_score,
                    is_played: true,
                    status: 'completed'
                });
                Swal.fire('Success!', 'Score updated successfully', 'success');
                closeScoreModal();
                fetchMatches();
            } catch (error) {
                Swal.fire('Error!', 'Failed to update score', 'error');
            }
        };

        const deleteMatch = async (match) => {
            const result = await Swal.fire({
                title: 'Are you sure?',
                text: `Delete match?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                confirmButtonText: 'Yes, delete'
            });

            if (result.isConfirmed) {
                try {
                    await axios.delete(`/api/admin/matches/${match.id}`);
                    Swal.fire('Deleted!', 'Match deleted successfully', 'success');
                    fetchMatches();
                } catch (error) {
                    Swal.fire('Error!', 'Failed to delete match', 'error');
                }
            }
        };

        const resetFilters = () => {
            filters.value = {
                stage: '',
                status: '',
                date: ''
            };
            fetchMatches();
        };

        const formatDate = (date) => {
            return new Date(date).toLocaleString();
        };

        const closeModal = () => {
            showModal.value = false;
            editingMatch.value = null;
        };

        const closeScoreModal = () => {
            showScoreModal.value = false;
            selectedMatch.value = null;
        };

        onMounted(() => {
            fetchMatches();
            fetchTeamsAndStadiums();
        });

        return {
            matches,
            allTeams,
            allStadiums,
            showModal,
            showScoreModal,
            form,
            scoreForm,
            selectedMatch,
            filters,
            modalTitle,
            openMatchModal,
            editMatch,
            saveMatch,
            updateScore,
            saveScore,
            deleteMatch,
            resetFilters,
            formatDate,
            closeModal,
            closeScoreModal
        };
    }
}
</script>
