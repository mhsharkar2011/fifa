<template>
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-4xl font-bold text-center mb-8">Group Stage</h1>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            <div v-for="group in groups" :key="group.name" class="bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="gradient-bg text-white p-4">
                    <h2 class="text-2xl font-bold">Group {{ group.name }}</h2>
                </div>
                <div class="p-4">
                    <div class="space-y-3">
                        <div v-for="team in group.teams" :key="team.name"
                             class="flex items-center justify-between p-2 hover:bg-gray-50 rounded-lg">
                            <div class="flex items-center space-x-3">
                                <span class="text-2xl">{{ team.flag }}</span>
                                <span class="font-semibold">{{ team.name }}</span>
                            </div>
                            <div class="flex space-x-3 text-sm font-semibold">
                                <span class="text-gray-600">{{ team.points }} pts</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';

const groups = ref([
    {
        name: 'A',
        teams: [
            { name: 'Mexico', flag: '🇲🇽', points: 0 },
            { name: 'TBD', flag: '❓', points: 0 },
            { name: 'TBD', flag: '❓', points: 0 },
            { name: 'TBD', flag: '❓', points: 0 }
        ]
    },
    {
        name: 'B',
        teams: [
            { name: 'USA', flag: '🇺🇸', points: 0 },
            { name: 'TBD', flag: '❓', points: 0 },
            { name: 'TBD', flag: '❓', points: 0 },
            { name: 'TBD', flag: '❓', points: 0 }
        ]
    },
    {
        name: 'C',
        teams: [
            { name: 'Canada', flag: '🇨🇦', points: 0 },
            { name: 'TBD', flag: '❓', points: 0 },
            { name: 'TBD', flag: '❓', points: 0 },
            { name: 'TBD', flag: '❓', points: 0 }
        ]
    }
]);
</script>
