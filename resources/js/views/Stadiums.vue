<template>
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-4xl font-bold text-center mb-8">Host Stadiums</h1>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div v-for="stadium in stadiums" :key="stadium.name" class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition">
                <div class="h-48 bg-cover bg-center" :style="{ backgroundImage: `url(${stadium.image})` }">
                    <div class="bg-black bg-opacity-50 h-full flex items-center justify-center">
                        <div class="text-center text-white">
                            <div class="text-4xl mb-2">{{ stadium.flag }}</div>
                            <h3 class="text-xl font-bold">{{ stadium.city }}</h3>
                        </div>
                    </div>
                </div>
                <div class="p-6">
                    <h2 class="text-2xl font-bold mb-2">{{ stadium.name }}</h2>
                    <p class="text-gray-600 mb-4">{{ stadium.city }}, {{ stadium.country }}</p>
                    <div class="space-y-2">
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-gray-600">Capacity:</span>
                            <span class="font-semibold">{{ stadium.capacity }}</span>
                        </div>
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-gray-600">Matches:</span>
                            <span class="font-semibold">{{ stadium.matches }}</span>
                        </div>
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-gray-600">Opened:</span>
                            <span class="font-semibold">{{ stadium.opened }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';

const stadiums = ref([
    {
        name: 'MetLife Stadium',
        city: 'East Rutherford',
        country: 'USA',
        flag: '🇺🇸',
        capacity: '82,500',
        matches: '8 (including Final)',
        opened: '2010',
        image: 'https://images.unsplash.com/photo-1522778119026-d647f0598a8f?w=400'
    },
    {
        name: 'Estadio Azteca',
        city: 'Mexico City',
        country: 'Mexico',
        flag: '🇲🇽',
        capacity: '87,523',
        matches: '6 (including Opening)',
        opened: '1966',
        image: 'https://images.unsplash.com/photo-1522778119026-d647f0598a8f?w=400'
    },
    {
        name: 'SoFi Stadium',
        city: 'Los Angeles',
        country: 'USA',
        flag: '🇺🇸',
        capacity: '70,240',
        matches: '7',
        opened: '2020',
        image: 'https://images.unsplash.com/photo-1522778119026-d647f0598a8f?w=400'
    },
    {
        name: 'BMO Field',
        city: 'Toronto',
        country: 'Canada',
        flag: '🇨🇦',
        capacity: '45,500',
        matches: '5',
        opened: '2007',
        image: 'https://images.unsplash.com/photo-1522778119026-d647f0598a8f?w=400'
    },
    {
        name: 'AT&T Stadium',
        city: 'Arlington',
        country: 'USA',
        flag: '🇺🇸',
        capacity: '80,000',
        matches: '6',
        opened: '2009',
        image: 'https://images.unsplash.com/photo-1522778119026-d647f0598a8f?w=400'
    },
    {
        name: 'BC Place',
        city: 'Vancouver',
        country: 'Canada',
        flag: '🇨🇦',
        capacity: '54,500',
        matches: '5',
        opened: '1983',
        image: 'https://images.unsplash.com/photo-1522778119026-d647f0598a8f?w=400'
    }
]);
</script>
