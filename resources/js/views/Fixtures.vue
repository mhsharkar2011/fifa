<template>
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-4xl font-bold text-center mb-8">Match Schedule</h1>

        <!-- Filters -->
        <div class="flex flex-wrap gap-4 mb-8 justify-center">
            <button v-for="stage in stages" :key="stage"
                    @click="selectedStage = stage"
                    :class="[
                        'px-6 py-2 rounded-full font-semibold transition',
                        selectedStage === stage
                            ? 'gradient-bg text-white'
                            : 'bg-white text-gray-700 hover:shadow-md'
                    ]">
                {{ stage }}
            </button>
        </div>

        <!-- Matches by Date -->
        <div v-for="date in groupedMatches" :key="date.date" class="mb-8">
            <h2 class="text-2xl font-bold mb-4 flex items-center">
                <span class="bg-fifa-primary text-white px-4 py-2 rounded-lg">{{ formatDate(date.date) }}</span>
            </h2>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div v-for="match in date.matches" :key="match.id" class="match-card hover:shadow-lg transition">
                    <div class="flex items-center justify-between">
                        <div class="text-center flex-1">
                            <div class="text-3xl mb-2">{{ match.homeFlag }}</div>
                            <div class="font-bold">{{ match.homeTeam }}</div>
                        </div>
                        <div class="mx-2 text-center">
                            <div class="text-xl font-bold text-fifa-primary">VS</div>
                            <div class="text-xs text-gray-500 mt-1">{{ match.time }}</div>
                        </div>
                        <div class="text-center flex-1">
                            <div class="text-3xl mb-2">{{ match.awayFlag }}</div>
                            <div class="font-bold">{{ match.awayTeam }}</div>
                        </div>
                    </div>
                    <div class="text-center mt-3 pt-3 border-t text-sm text-gray-600">
                        <div>🏟️ {{ match.stadium }}, {{ match.city }}</div>
                        <div class="text-xs text-fifa-primary mt-1">{{ match.stage }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue';

const selectedStage = ref('All');
const stages = ['All', 'Group Stage', 'Round of 32', 'Round of 16', 'Quarter-finals', 'Semi-finals', 'Final'];

const allMatches = ref([
    { id: 1, date: '2026-06-11', time: '16:00', homeTeam: 'Mexico', homeFlag: '🇲🇽', awayTeam: 'New Zealand', awayFlag: '🇳🇿', stadium: 'Estadio Azteca', city: 'Mexico City', stage: 'Group Stage' },
    { id: 2, date: '2026-06-11', time: '20:00', homeTeam: 'USA', homeFlag: '🇺🇸', awayTeam: 'TBD', awayFlag: '❓', stadium: 'SoFi Stadium', city: 'Los Angeles', stage: 'Group Stage' },
    { id: 3, date: '2026-06-12', time: '18:00', homeTeam: 'Canada', homeFlag: '🇨🇦', awayTeam: 'TBD', awayFlag: '❓', stadium: 'BMO Field', city: 'Toronto', stage: 'Group Stage' },
    { id: 4, date: '2026-07-14', time: '20:00', homeTeam: 'TBD', homeFlag: '❓', awayTeam: 'TBD', awayFlag: '❓', stadium: 'Mercedes-Benz Stadium', city: 'Atlanta', stage: 'Semi-finals' },
    { id: 5, date: '2026-07-19', time: '18:00', homeTeam: 'TBD', homeFlag: '❓', awayTeam: 'TBD', awayFlag: '❓', stadium: 'MetLife Stadium', city: 'New Jersey', stage: 'Final' },
]);

const formatDate = (dateString) => {
    const options = { weekday: 'long', month: 'long', day: 'numeric', year: 'numeric' };
    return new Date(dateString).toLocaleDateString('en-US', options);
};

const groupedMatches = computed(() => {
    let filtered = allMatches.value;
    if (selectedStage.value !== 'All') {
        filtered = filtered.filter(m => m.stage === selectedStage.value);
    }

    const groups = {};
    filtered.forEach(match => {
        if (!groups[match.date]) {
            groups[match.date] = { date: match.date, matches: [] };
        }
        groups[match.date].matches.push(match);
    });
    return Object.values(groups);
});
</script>
