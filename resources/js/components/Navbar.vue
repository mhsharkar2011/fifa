<template>
    <nav class="bg-gradient-to-r from-[#1a2b4c] to-[#2c3e66] text-white shadow-lg sticky top-0 z-50">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <!-- Logo -->
                <div class="flex items-center space-x-3 cursor-pointer" @click="$router.push('/')">
                    <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center">
                        <span class="text-[#1a2b4c] font-bold text-2xl">⚽</span>
                    </div>
                    <div class="hidden md:block">
                        <h1 class="text-xl font-bold">FIFA World Cup</h1>
                        <p class="text-xs opacity-90">2026 · USA · Canada · Mexico</p>
                    </div>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden md:flex space-x-6">
                    <router-link to="/" class="px-3 py-2 rounded-lg transition-all duration-300 hover:bg-white hover:text-[#1a2b4c] font-medium"
                                 active-class="border-b-2 border-[#f1c40f]">
                        Home
                    </router-link>
                    <router-link to="/fixtures" class="px-3 py-2 rounded-lg transition-all duration-300 hover:bg-white hover:text-[#1a2b4c] font-medium">
                        Fixtures
                    </router-link>
                    <router-link to="/groups" class="px-3 py-2 rounded-lg transition-all duration-300 hover:bg-white hover:text-[#1a2b4c] font-medium">
                        Groups
                    </router-link>
                    <router-link to="/knockout" class="px-3 py-2 rounded-lg transition-all duration-300 hover:bg-white hover:text-[#1a2b4c] font-medium">
                        Knockout
                    </router-link>
                    <router-link to="/stadiums" class="px-3 py-2 rounded-lg transition-all duration-300 hover:bg-white hover:text-[#1a2b4c] font-medium">
                        Stadiums
                    </router-link>
                    <router-link to="/statistics" class="px-3 py-2 rounded-lg transition-all duration-300 hover:bg-white hover:text-[#1a2b4c] font-medium">
                        Statistics
                    </router-link>
                </div>

                <!-- Mobile Menu Button -->
                <button @click="isMobileMenuOpen = !isMobileMenuOpen" class="md:hidden">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>

            <!-- Mobile Menu -->
            <div v-show="isMobileMenuOpen" class="md:hidden pb-4 space-y-2">
                <router-link to="/" class="block py-2 hover:bg-blue-800 px-4 rounded">Home</router-link>
                <router-link to="/fixtures" class="block py-2 hover:bg-blue-800 px-4 rounded">Fixtures</router-link>
                <router-link to="/groups" class="block py-2 hover:bg-blue-800 px-4 rounded">Groups</router-link>
                <router-link to="/knockout" class="block py-2 hover:bg-blue-800 px-4 rounded">Knockout</router-link>
                <router-link to="/stadiums" class="block py-2 hover:bg-blue-800 px-4 rounded">Stadiums</router-link>
                <router-link to="/statistics" class="block py-2 hover:bg-blue-800 px-4 rounded">Statistics</router-link>
            </div>
        </div>
    </nav>
</template>

<script>
import { ref } from 'vue';

export default {
    name: 'Navbar',
    setup() {
        const isMobileMenuOpen = ref(false);

        return {
            isMobileMenuOpen
        };
    }
}
</script>
