<template>
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-4xl font-bold text-center mb-8">Knockout Stage</h1>

        <!-- Bracket Visualization -->
        <div class="overflow-x-auto">
            <div class="min-w-[1024px]">
                <!-- Round of 32 -->
                <div class="mb-12">
                    <h2 class="text-2xl font-bold mb-4 text-center">Round of 32</h2>
                    <div class="grid grid-cols-8 gap-2">
                        <div v-for="(match, index) in round32" :key="index" class="match-card text-sm">
                            <div class="flex items-center justify-between p-1">
                                <span>{{ match.team1.flag }} {{ match.team1.name }}</span>
                                <span class="font-bold">{{ match.score1 }}</span>
                            </div>
                            <div class="flex items-center justify-between p-1 border-t">
                                <span>{{ match.team2.flag }} {{ match.team2.name }}</span>
                                <span class="font-bold">{{ match.score2 }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Round of 16 -->
                <div class="mb-12">
                    <h2 class="text-2xl font-bold mb-4 text-center">Round of 16</h2>
                    <div class="grid grid-cols-4 gap-2">
                        <div v-for="(match, index) in round16" :key="index" class="match-card text-sm">
                            <div class="flex items-center justify-between p-1">
                                <span>{{ match.team1.flag }} {{ match.team1.name }}</span>
                                <span class="font-bold">{{ match.score1 }}</span>
                            </div>
                            <div class="flex items-center justify-between p-1 border-t">
                                <span>{{ match.team2.flag }} {{ match.team2.name }}</span>
                                <span class="font-bold">{{ match.score2 }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quarter Finals -->
                <div class="mb-12">
                    <h2 class="text-2xl font-bold mb-4 text-center">Quarter Finals</h2>
                    <div class="grid grid-cols-2 gap-4">
                        <div v-for="(match, index) in quarterFinals" :key="index" class="match-card">
                            <div class="flex items-center justify-between p-2">
                                <span>{{ match.team1.flag }} {{ match.team1.name }}</span>
                                <span class="font-bold">{{ match.score1 }}</span>
                            </div>
                            <div class="flex items-center justify-between p-2 border-t">
                                <span>{{ match.team2.flag }} {{ match.team2.name }}</span>
                                <span class="font-bold">{{ match.score2 }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Semi Finals -->
                <div class="mb-12">
                    <h2 class="text-2xl font-bold mb-4 text-center">Semi Finals</h2>
                    <div class="grid grid-cols-2 gap-4">
                        <div v-for="(match, index) in semiFinals" :key="index" class="match-card">
                            <div class="flex items-center justify-between p-2">
                                <span>{{ match.team1.flag }} {{ match.team1.name }}</span>
                                <span class="font-bold">{{ match.score1 }}</span>
                            </div>
                            <div class="flex items-center justify-between p-2 border-t">
                                <span>{{ match.team2.flag }} {{ match.team2.name }}</span>
                                <span class="font-bold">{{ match.score2 }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Final -->
                <div>
                    <h2 class="text-2xl font-bold mb-4 text-center">Final - July 19, 2026</h2>
                    <div class="max-w-md mx-auto match-card">
                        <div class="flex items-center justify-between p-4">
                            <div class="text-center flex-1">
                                <div class="text-4xl mb-2">{{ final.team1.flag }}</div>
                                <div class="font-bold">{{ final.team1.name }}</div>
                            </div>
                            <div class="text-3xl font-bold mx-4">{{ final.score1 }} - {{ final.score2 }}</div>
                            <div class="text-center flex-1">
                                <div class="text-4xl mb-2">{{ final.team2.flag }}</div>
                                <div class="font-bold">{{ final.team2.name }}</div>
                            </div>
                        </div>
                        <div class="text-center text-sm text-gray-600 mt-2">
                            🏆 MetLife Stadium, New Jersey
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';

const round32 = ref(Array(16).fill({
    team1: { name: 'TBD', flag: '❓' },
    team2: { name: 'TBD', flag: '❓' },
    score1: 0,
    score2: 0
}));

const round16 = ref(Array(8).fill({
    team1: { name: 'TBD', flag: '❓' },
    team2: { name: 'TBD', flag: '❓' },
    score1: 0,
    score2: 0
}));

const quarterFinals = ref([
    { team1: { name: 'Brazil', flag: '🇧🇷' }, team2: { name: 'Germany', flag: '🇩🇪' }, score1: 2, score2: 1 },
    { team1: { name: 'Argentina', flag: '🇦🇷' }, team2: { name: 'France', flag: '🇫🇷' }, score1: 1, score2: 1 },
    { team1: { name: 'England', flag: '🏴󠁧󠁢󠁥󠁮󠁧󠁿' }, team2: { name: 'Spain', flag: '🇪🇸' }, score1: 2, score2: 0 },
    { team1: { name: 'Netherlands', flag: '🇳🇱' }, team2: { name: 'Portugal', flag: '🇵🇹' }, score1: 1, score2: 2 }
]);

const semiFinals = ref([
    { team1: { name: 'Brazil', flag: '🇧🇷' }, team2: { name: 'Argentina', flag: '🇦🇷' }, score1: 2, score2: 1 },
    { team1: { name: 'England', flag: '🏴󠁧󠁢󠁥󠁮󠁧󠁿' }, team2: { name: 'Portugal', flag: '🇵🇹' }, score1: 1, score2: 0 }
]);

const final = ref({
    team1: { name: 'Brazil', flag: '🇧🇷' },
    team2: { name: 'England', flag: '🏴󠁧󠁢󠁥󠁮󠁧󠁿' },
    score1: 3,
    score2: 1
});
</script>
