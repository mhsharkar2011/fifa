<template>
    <nav class="gradient-bg text-white shadow-lg sticky top-0 z-50">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <!-- Logo -->
                <div class="flex items-center space-x-3 cursor-pointer" @click="$router.push('/')">
                    <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center">
                        <span class="text-fifa-primary font-bold text-2xl">⚽</span>
                    </div>
                    <div class="hidden md:block">
                        <h1 class="text-xl font-bold">FIFA World Cup</h1>
                        <p class="text-xs opacity-90">2026 · USA · Canada · Mexico</p>
                    </div>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden md:flex space-x-6">
                    <router-link to="/" class="nav-link" active-class="border-b-2 border-fifa-gold">
                        Home
                    </router-link>
                    <router-link to="/fixtures" class="nav-link">Fixtures</router-link>
                    <router-link to="/groups" class="nav-link">Groups</router-link>
                    <router-link to="/knockout" class="nav-link">Knockout</router-link>
                    <router-link to="/stadiums" class="nav-link">Stadiums</router-link>
                    <router-link to="/statistics" class="nav-link">Statistics</router-link>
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

<script setup>
import { ref } from 'vue';

const isMobileMenuOpen = ref(false);
</script>

<style scoped>
.nav-link {
    @apply px-3 py-2 rounded-lg transition-all duration-300 hover:bg-white hover:text-fifa-primary font-medium;
}
.router-link-active {
    @apply border-b-2 border-fifa-gold text-fifa-gold;
}
</style>
