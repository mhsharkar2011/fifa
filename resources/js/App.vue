<template>
    <div class="min-h-screen bg-gradient-to-br from-blue-50 to-gray-100">
        <Navbar />
        <router-view />
        <Footer />
    </div>
</template>

<script setup>
import Navbar from './components/Navbar.vue';
import Footer from './components/Footer.vue';
</script>
