<template>
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-4xl font-bold text-center mb-8">Tournament Statistics</h1>

        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
            <div class="gradient-bg text-white rounded-xl p-6 text-center">
                <div class="text-4xl mb-2">⚽</div>
                <div class="text-3xl font-bold">64</div>
                <div class="text-sm">Total Matches</div>
            </div>
            <div class="gradient-bg text-white rounded-xl p-6 text-center">
                <div class="text-4xl mb-2">🌍</div>
                <div class="text-3xl font-bold">48</div>
                <div class="text-sm">Teams</div>
            </div>
            <div class="gradient-bg text-white rounded-xl p-6 text-center">
                <div class="text-4xl mb-2">🏟️</div>
                <div class="text-3xl font-bold">16</div>
                <div class="text-sm">Stadiums</div>
            </div>
            <div class="gradient-bg text-white rounded-xl p-6 text-center">
                <div class="text-4xl mb-2">👥</div>
                <div class="text-3xl font-bold">5M+</div>
                <div class="text-sm">Expected Fans</div>
            </div>
        </div>

        <div class="grid lg:grid-cols-2 gap-8">
            <!-- Top Scorers -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h2 class="text-2xl font-bold mb-4 flex items-center">
                    <span class="text-3xl mr-2">⚽</span> Top Scorers
                </h2>
                <div class="space-y-3">
                    <div v-for="(player, index) in topScorers" :key="player.name"
                         class="flex items-center justify-between p-3 hover:bg-gray-50 rounded-lg">
                        <div class="flex items-center space-x-3">
                            <span class="font-bold text-lg w-8">{{ index + 1 }}</span>
                            <span class="text-2xl">{{ player.flag }}</span>
                            <div>
                                <div class="font-semibold">{{ player.name }}</div>
                                <div class="text-xs text-gray-500">{{ player.team }}</div>
                            </div>
                        </div>
                        <div class="text-2xl font-bold text-fifa-primary">{{ player.goals }}</div>
                    </div>
                </div>
            </div>

            <!-- Team Statistics -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h2 class="text-2xl font-bold mb-4 flex items-center">
                    <span class="text-3xl mr-2">📊</span> Team Performance
                </h2>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b-2 border-gray-200">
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
                            <tr v-for="team in teamStats" :key="team.name"
                                class="border-b border-gray-100 hover:bg-gray-50">
                                <td class="py-2">
                                    <div class="flex items-center space-x-2">
                                        <span>{{ team.flag }}</span>
                                        <span class="font-medium">{{ team.name }}</span>
                                    </div>
                                </td>
                                <td class="text-center">{{ team.played }}</td>
                                <td class="text-center">{{ team.won }}</td>
                                <td class="text-center">{{ team.drawn }}</td>
                                <td class="text-center">{{ team.lost }}</td>
                                <td class="text-center">{{ team.goalsFor }}</td>
                                <td class="text-center">{{ team.goalsAgainst }}</td>
                                <td class="text-center font-bold">{{ team.points }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Match Stats -->
        <div class="mt-8 bg-white rounded-xl shadow-lg p-6">
            <h2 class="text-2xl font-bold mb-4">Match Statistics</h2>
            <div class="grid md:grid-cols-3 gap-6">
                <div class="text-center p-4 bg-gray-50 rounded-lg">
                    <div class="text-3xl mb-2">🎯</div>
                    <div class="text-2xl font-bold text-fifa-primary">3.2</div>
                    <div class="text-sm text-gray-600">Average Goals Per Match</div>
                </div>
                <div class="text-center p-4 bg-gray-50 rounded-lg">
                    <div class="text-3xl mb-2">🟨</div>
                    <div class="text-2xl font-bold text-fifa-primary">4.1</div>
                    <div class="text-sm text-gray-600">Yellow Cards Per Match</div>
                </div>
                <div class="text-center p-4 bg-gray-50 rounded-lg">
                    <div class="text-3xl mb-2">🟥</div>
                    <div class="text-2xl font-bold text-fifa-primary">0.2</div>
                    <div class="text-sm text-gray-600">Red Cards Per Match</div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';

const topScorers = ref([
    { name: 'Kylian Mbappé', team: 'France', flag: '🇫🇷', goals: 7 },
    { name: 'Lionel Messi', team: 'Argentina', flag: '🇦🇷', goals: 6 },
    { name: 'Julian Alvarez', team: 'Argentina', flag: '🇦🇷', goals: 4 },
    { name: 'Olivier Giroud', team: 'France', flag: '🇫🇷', goals: 4 },
    { name: 'Richarlison', team: 'Brazil', flag: '🇧🇷', goals: 3 }
]);

const teamStats = ref([
    { name: 'Brazil', flag: '🇧🇷', played: 7, won: 6, drawn: 0, lost: 1, goalsFor: 16, goalsAgainst: 6, points: 18 },
    { name: 'Argentina', flag: '🇦🇷', played: 7, won: 5, drawn: 2, lost: 0, goalsFor: 15, goalsAgainst: 5, points: 17 },
    { name: 'France', flag: '🇫🇷', played: 7, won: 5, drawn: 1, lost: 1, goalsFor: 14, goalsAgainst: 8, points: 16 },
    { name: 'England', flag: '🏴󠁧󠁢󠁥󠁮󠁧󠁿', played: 6, won: 4, drawn: 1, lost: 1, goalsFor: 13, goalsAgainst: 7, points: 13 },
    { name: 'Portugal', flag: '🇵🇹', played: 5, won: 4, drawn: 0, lost: 1, goalsFor: 11, goalsAgainst: 5, points: 12 }
]);
</script>
