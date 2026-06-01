<template>
    <div>
        <h1 class="text-3xl font-bold mb-8">Group Management</h1>

        <div class="grid lg:grid-cols-3 gap-6">
            <div v-for="group in groups" :key="group.name" class="bg-white rounded-lg shadow-lg overflow-hidden">
                <div class="bg-gradient-to-r from-[#1a2b4c] to-[#2c3e66] text-white p-4">
                    <h2 class="text-2xl font-bold">Group {{ group.name }}</h2>
                </div>
                <div class="p-4">
                    <div v-for="team in group.teams" :key="team.id"
                         class="flex items-center justify-between p-2 hover:bg-gray-50 rounded-lg mb-2">
                        <div class="flex items-center space-x-3">
                            <span class="text-2xl">{{ team.flag_emoji }}</span>
                            <span class="font-semibold">{{ team.name }}</span>
                        </div>
                        <div class="flex space-x-3 text-sm">
                            <span class="text-gray-600">{{ team.played }} P</span>
                            <span class="text-gray-600">{{ team.points }} pts</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import { ref, onMounted } from 'vue';
import axios from 'axios';

export default {
    name: 'AdminGroups',
    setup() {
        const groups = ref([]);

        const fetchGroups = async () => {
            try {
                const response = await axios.get('/api/admin/groups');
                groups.value = response.data;
            } catch (error) {
                console.error('Error fetching groups:', error);
            }
        };

        onMounted(() => {
            fetchGroups();
        });

        return {
            groups
        };
    }
}
</script>
