<template>
    <div>
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold">Stadiums Management</h1>
            <button @click="openStadiumModal"
                    class="bg-[#e74c3c] text-white px-4 py-2 rounded-lg hover:bg-red-600 transition">
                + Add New Stadium
            </button>
        </div>

        <!-- Stadiums Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div v-for="stadium in stadiums" :key="stadium.id"
                 class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition">
                <div class="h-48 bg-gradient-to-r from-[#1a2b4c] to-[#2c3e66] flex items-center justify-center">
                    <div class="text-6xl">🏟️</div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-2">{{ stadium.name }}</h3>
                    <p class="text-gray-600 mb-2">{{ stadium.city }}, {{ stadium.country }}</p>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-500">Capacity:</span>
                            <span class="font-semibold">{{ stadium.capacity }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Year Opened:</span>
                            <span class="font-semibold">{{ stadium.year_opened }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Matches Hosted:</span>
                            <span class="font-semibold">{{ stadium.matches_count || 0 }}</span>
                        </div>
                    </div>
                    <div class="flex justify-end space-x-2 mt-4 pt-4 border-t">
                        <button @click="editStadium(stadium)"
                                class="text-blue-600 hover:text-blue-900">
                            Edit
                        </button>
                        <button @click="deleteStadium(stadium)"
                                class="text-red-600 hover:text-red-900">
                            Delete
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stadium Modal -->
        <div v-if="showModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
            <div class="bg-white rounded-lg p-6 w-full max-w-md">
                <h2 class="text-2xl font-bold mb-4">{{ modalTitle }}</h2>
                <form @submit.prevent="saveStadium">
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-2">Stadium Name</label>
                        <input type="text" v-model="form.name" required
                               class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:border-[#e74c3c]">
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium mb-2">City</label>
                            <input type="text" v-model="form.city" required
                                   class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:border-[#e74c3c]">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-2">Country</label>
                            <input type="text" v-model="form.country" required
                                   class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:border-[#e74c3c]">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium mb-2">Country Code</label>
                            <input type="text" v-model="form.country_code" maxlength="3" required
                                   class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:border-[#e74c3c]">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-2">Capacity</label>
                            <input type="text" v-model="form.capacity" required
                                   class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:border-[#e74c3c]">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium mb-2">Year Opened</label>
                            <input type="number" v-model="form.year_opened" required
                                   class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:border-[#e74c3c]">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-2">Matches Count</label>
                            <input type="number" v-model="form.matches_count"
                                   class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:border-[#e74c3c]">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-2">Description (Optional)</label>
                        <textarea v-model="form.description" rows="3"
                                  class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:border-[#e74c3c]"></textarea>
                    </div>

                    <div class="flex justify-end space-x-3">
                        <button type="button" @click="closeModal"
                                class="px-4 py-2 border rounded-lg hover:bg-gray-50">
                            Cancel
                        </button>
                        <button type="submit"
                                class="px-4 py-2 bg-[#e74c3c] text-white rounded-lg hover:bg-red-600">
                            Save Stadium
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
    name: 'AdminStadiums',
    setup() {
        const stadiums = ref([]);
        const showModal = ref(false);
        const editingStadium = ref(null);
        const form = ref({
            name: '',
            city: '',
            country: '',
            country_code: '',
            capacity: '',
            year_opened: '',
            matches_count: 0,
            description: ''
        });

        const modalTitle = computed(() => editingStadium.value ? 'Edit Stadium' : 'Add New Stadium');

        const fetchStadiums = async () => {
            try {
                const response = await axios.get('/api/admin/stadiums');
                stadiums.value = response.data;
            } catch (error) {
                console.error('Error fetching stadiums:', error);
                Swal.fire('Error!', 'Failed to load stadiums', 'error');
            }
        };

        const openStadiumModal = () => {
            editingStadium.value = null;
            form.value = {
                name: '',
                city: '',
                country: '',
                country_code: '',
                capacity: '',
                year_opened: new Date().getFullYear(),
                matches_count: 0,
                description: ''
            };
            showModal.value = true;
        };

        const editStadium = (stadium) => {
            editingStadium.value = stadium;
            form.value = { ...stadium };
            showModal.value = true;
        };

        const saveStadium = async () => {
            try {
                if (editingStadium.value) {
                    await axios.put(`/api/admin/stadiums/${editingStadium.value.id}`, form.value);
                    Swal.fire('Success!', 'Stadium updated successfully', 'success');
                } else {
                    await axios.post('/api/admin/stadiums', form.value);
                    Swal.fire('Success!', 'Stadium created successfully', 'success');
                }
                closeModal();
                fetchStadiums();
            } catch (error) {
                console.error('Error saving stadium:', error);
                Swal.fire('Error!', 'Failed to save stadium', 'error');
            }
        };

        const deleteStadium = async (stadium) => {
            const result = await Swal.fire({
                title: 'Are you sure?',
                text: `Delete ${stadium.name}?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete'
            });

            if (result.isConfirmed) {
                try {
                    await axios.delete(`/api/admin/stadiums/${stadium.id}`);
                    Swal.fire('Deleted!', 'Stadium deleted successfully', 'success');
                    fetchStadiums();
                } catch (error) {
                    console.error('Error deleting stadium:', error);
                    Swal.fire('Error!', 'Failed to delete stadium', 'error');
                }
            }
        };

        const closeModal = () => {
            showModal.value = false;
            editingStadium.value = null;
        };

        onMounted(() => {
            fetchStadiums();
        });

        return {
            stadiums,
            showModal,
            form,
            modalTitle,
            openStadiumModal,
            editStadium,
            saveStadium,
            deleteStadium,
            closeModal
        };
    }
}
</script>
