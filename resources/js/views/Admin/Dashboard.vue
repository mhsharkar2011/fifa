<template>
    <div>
        <h1 class="text-3xl font-bold mb-8">Dashboard</h1>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 mb-8">
            <div v-for="stat in stats" :key="stat.label"
                 class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition">
                <div class="text-4xl mb-2">{{ stat.icon }}</div>
                <div class="text-2xl font-bold">{{ stat.value }}</div>
                <div class="text-gray-600 text-sm">{{ stat.label }}</div>
            </div>
        </div>

        <!-- Recent Matches -->
        <div class="bg-white rounded-lg shadow">
            <div class="p-6 border-b">
                <h2 class="text-xl font-bold">Recent Matches</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Home</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Away</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Stadium</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Score</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <tr v-for="match in recentMatches" :key="match.id">
                            <td class="px-6 py-4">{{ formatDate(match.match_datetime) }}</td>
                            <td class="px-6 py-4">{{ match.home_team?.flag_emoji }} {{ match.home_team?.name }}</td>
                            <td class="px-6 py-4">{{ match.away_team?.flag_emoji }} {{ match.away_team?.name }}</td>
                            <td class="px-6 py-4">{{ match.stadium?.name }}</td>
                            <td class="px-6 py-4 font-bold">
                                {{ match.is_played ? `${match.home_score} - ${match.away_score}` : 'vs' }}
                            </td>
                            <td class="px-6 py-4">
                                <span :class="getStatusClass(match.status)" class="px-2 py-1 rounded-full text-xs">
                                    {{ match.status }}
                                </span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</template>

<script>
import { ref, onMounted } from 'vue';
import axios from 'axios';

export default {
    name: 'AdminDashboard',
    setup() {
        const stats = ref([
            { label: 'Teams', value: 0, icon: '🏆' },
            { label: 'Stadiums', value: 0, icon: '🏟️' },
            { label: 'Total Matches', value: 0, icon: '⚽' },
            { label: 'Completed', value: 0, icon: '✅' },
            { label: 'Upcoming', value: 0, icon: '📅' }
        ]);

        const recentMatches = ref([]);

        const fetchDashboardData = async () => {
            try {
                const response = await axios.get('/api/admin/dashboard');
                const data = response.data;

                stats.value = [
                    { label: 'Teams', value: data.teams, icon: '🏆' },
                    { label: 'Stadiums', value: data.stadia, icon: '🏟️' },
                    { label: 'Total Matches', value: data.matches, icon: '⚽' },
                    { label: 'Completed', value: data.completed_matches, icon: '✅' },
                    { label: 'Upcoming', value: data.upcoming_matches, icon: '📅' }
                ];

                recentMatches.value = data.recent_matches;
            } catch (error) {
                console.error('Error fetching dashboard data:', error);
            }
        };

        const formatDate = (date) => {
            return new Date(date).toLocaleString();
        };

        const getStatusClass = (status) => {
            const classes = {
                scheduled: 'bg-yellow-100 text-yellow-800',
                live: 'bg-red-100 text-red-800',
                completed: 'bg-green-100 text-green-800',
                postponed: 'bg-gray-100 text-gray-800'
            };
            return classes[status] || classes.scheduled;
        };

        onMounted(() => {
            fetchDashboardData();
        });

        return {
            stats,
            recentMatches,
            formatDate,
            getStatusClass
        };
    }
}
</script>
