<template>
    <div>
        <h1 class="text-3xl font-bold mb-8">Tournament Statistics</h1>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow p-6 text-center">
                <div class="text-4xl mb-2">⚽</div>
                <div class="text-2xl font-bold">{{ totalGoals }}</div>
                <div class="text-gray-600">Total Goals</div>
            </div>
            <div class="bg-white rounded-lg shadow p-6 text-center">
                <div class="text-4xl mb-2">🎯</div>
                <div class="text-2xl font-bold">{{ averageGoals }}</div>
                <div class="text-gray-600">Avg Goals/Match</div>
            </div>
            <div class="bg-white rounded-lg shadow p-6 text-center">
                <div class="text-4xl mb-2">🟨</div>
                <div class="text-2xl font-bold">{{ totalYellowCards }}</div>
                <div class="text-gray-600">Yellow Cards</div>
            </div>
            <div class="bg-white rounded-lg shadow p-6 text-center">
                <div class="text-4xl mb-2">🟥</div>
                <div class="text-2xl font-bold">{{ totalRedCards }}</div>
                <div class="text-gray-600">Red Cards</div>
            </div>
        </div>

        <div class="grid lg:grid-cols-2 gap-8">
            <!-- Top Scorers -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-bold mb-4">Top Scorers</h2>
                <div class="space-y-3">
                    <div v-for="(scorer, index) in topScorers" :key="scorer.id"
                         class="flex items-center justify-between p-3 hover:bg-gray-50 rounded-lg">
                        <div class="flex items-center space-x-3">
                            <span class="font-bold text-lg w-8">{{ index + 1 }}</span>
                            <div>
                                <div class="font-semibold">{{ scorer.name }}</div>
                                <div class="text-sm text-gray-500">{{ scorer.team_name }}</div>
                            </div>
                        </div>
                        <div class="text-2xl font-bold text-[#e74c3c]">{{ scorer.goals }}</div>
                    </div>
                </div>
            </div>

            <!-- Team Stats -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-bold mb-4">Team Performance</h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b">
                                <th class="text-left py-2">Team</th>
                                <th class="text-center">P</th>
                                <th class="text-center">W</th>
                                <th class="text-center">D</th>
                                <th class="text-center">L</th>
                                <th class="text-center">GF</th>
                                <th class="text-center">GA</th>
                                <th class="text-center">Pts</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="team in teamStats" :key="team.id" class="border-b">
                                <td class="py-2">
                                    {{ team.flag_emoji }} {{ team.name }}
                                </td>
                                <td class="text-center">{{ team.played }}</td>
                                <td class="text-center">{{ team.won }}</td>
                                <td class="text-center">{{ team.drawn }}</td>
                                <td class="text-center">{{ team.lost }}</td>
                                <td class="text-center">{{ team.goals_for }}</td>
                                <td class="text-center">{{ team.goals_against }}</td>
                                <td class="text-center font-bold">{{ team.points }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import { ref, computed, onMounted } from 'vue';
import axios from 'axios';

export default {
    name: 'AdminStatistics',
    setup() {
        const totalGoals = ref(0);
        const totalYellowCards = ref(0);
        const totalRedCards = ref(0);
        const topScorers = ref([]);
        const teamStats = ref([]);
        const totalMatches = ref(0);

        const averageGoals = computed(() => {
            if (totalMatches.value === 0) return '0.00';
            return (totalGoals.value / totalMatches.value).toFixed(2);
        });

        const fetchStatistics = async () => {
            try {
                const response = await axios.get('/api/admin/statistics');
                const data = response.data;
                totalGoals.value = data.total_goals;
                totalYellowCards.value = data.total_yellow_cards;
                totalRedCards.value = data.total_red_cards;
                topScorers.value = data.top_scorers;
                teamStats.value = data.team_stats;
                totalMatches.value = data.total_matches;
            } catch (error) {
                console.error('Error fetching statistics:', error);
            }
        };

        onMounted(() => {
            fetchStatistics();
        });

        return {
            totalGoals,
            totalYellowCards,
            totalRedCards,
            topScorers,
            teamStats,
            averageGoals
        };
    }
}
</script>
