<template>
    <main>
        <!-- Hero Section -->
        <section class="relative h-screen flex items-center justify-center overflow-hidden">
            <div class="absolute inset-0 bg-black opacity-50 z-10"></div>
            <div class="relative z-20 text-center text-white px-4">
                <h1 class="text-5xl md:text-7xl font-bold mb-4 animate-fade-in">
                    FIFA World Cup 2026
                </h1>
                <p class="text-xl md:text-2xl mb-8 animate-slide-up">
                    United · Canada · Mexico | June 11 - July 19, 2026
                </p>
                <div class="flex flex-col md:flex-row gap-4 justify-center animate-slide-up animation-delay-200">
                    <button @click="$router.push('/fixtures')"
                            class="bg-[#e74c3c] hover:bg-red-600 text-white px-8 py-3 rounded-full font-bold transition transform hover:scale-105">
                        View Full Schedule
                    </button>
                    <button class="bg-transparent border-2 border-white hover:bg-white hover:text-[#1a2b4c] px-8 py-3 rounded-full font-bold transition">
                        Buy Tickets
                    </button>
                </div>
            </div>

            <!-- Background Image -->
            <div class="absolute inset-0 bg-cover bg-center"
                 style="background-image: url('https://images.unsplash.com/photo-1522778119026-d647f0598a8f?w=1600');">
            </div>
        </section>

        <!-- Countdown Timer -->
        <section class="bg-gradient-to-r from-[#1a2b4c] to-[#2c3e66] text-white py-16">
            <div class="container mx-auto px-4 text-center">
                <h2 class="text-3xl font-bold mb-8">Countdown to Kickoff</h2>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6 max-w-4xl mx-auto">
                    <div class="bg-white bg-opacity-20 rounded-lg p-4 backdrop-blur-sm">
                        <div class="text-4xl md:text-5xl font-bold">{{ countdown.days }}</div>
                        <div class="text-sm">Days</div>
                    </div>
                    <div class="bg-white bg-opacity-20 rounded-lg p-4 backdrop-blur-sm">
                        <div class="text-4xl md:text-5xl font-bold">{{ countdown.hours }}</div>
                        <div class="text-sm">Hours</div>
                    </div>
                    <div class="bg-white bg-opacity-20 rounded-lg p-4 backdrop-blur-sm">
                        <div class="text-4xl md:text-5xl font-bold">{{ countdown.minutes }}</div>
                        <div class="text-sm">Minutes</div>
                    </div>
                    <div class="bg-white bg-opacity-20 rounded-lg p-4 backdrop-blur-sm">
                        <div class="text-4xl md:text-5xl font-bold">{{ countdown.seconds }}</div>
                        <div class="text-sm">Seconds</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Featured Matches -->
        <section class="py-16">
            <div class="container mx-auto px-4">
                <h2 class="text-3xl font-bold text-center mb-12">Featured Matches</h2>
                <div class="grid md:grid-cols-3 gap-6">
                    <div v-for="match in featuredMatches" :key="match.id"
                         class="bg-white rounded-xl shadow-md p-4 border border-gray-100 transition-all duration-300 hover:shadow-xl hover:-translate-y-1 cursor-pointer"
                         @click="$router.push('/fixtures')">
                        <div class="flex items-center justify-between mb-4">
                            <div class="text-center flex-1">
                                <div class="text-4xl mb-2">{{ match.team1.flag }}</div>
                                <div class="font-bold">{{ match.team1.name }}</div>
                            </div>
                            <div class="text-2xl font-bold mx-4 text-[#e74c3c]">VS</div>
                            <div class="text-center flex-1">
                                <div class="text-4xl mb-2">{{ match.team2.flag }}</div>
                                <div class="font-bold">{{ match.team2.name }}</div>
                            </div>
                        </div>
                        <div class="text-center text-gray-600 text-sm">
                            <div>🏟️ {{ match.stadium }}</div>
                            <div>📅 {{ match.date }} • {{ match.time }}</div>
                            <div class="mt-2 text-[#e74c3c] font-semibold">{{ match.stage }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Host Countries -->
        <section class="py-16 bg-gray-100">
            <div class="container mx-auto px-4">
                <h2 class="text-3xl font-bold text-center mb-12">Host Nations</h2>
                <div class="grid md:grid-cols-3 gap-8">
                    <div v-for="host in hosts" :key="host.name"
                         class="text-center group cursor-pointer">
                        <div class="text-8xl mb-4 transform group-hover:scale-110 transition duration-300">
                            {{ host.flag }}
                        </div>
                        <h3 class="text-2xl font-bold mb-2">{{ host.name }}</h3>
                        <p class="text-gray-600">{{ host.cities }} cities</p>
                        <p class="text-sm text-gray-500 mt-2">{{ host.stadiums }} stadiums</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Tournament Format Section (New Addition) -->
        <section class="py-16 bg-white">
            <div class="container mx-auto px-4">
                <h2 class="text-3xl font-bold text-center mb-12">Tournament Format</h2>
                <div class="grid md:grid-cols-4 gap-6">
                    <div class="text-center">
                        <div class="text-4xl mb-3">👥</div>
                        <div class="text-2xl font-bold text-[#1a2b4c]">48</div>
                        <div class="text-gray-600">Teams</div>
                    </div>
                    <div class="text-center">
                        <div class="text-4xl mb-3">📊</div>
                        <div class="text-2xl font-bold text-[#1a2b4c]">12</div>
                        <div class="text-gray-600">Groups</div>
                    </div>
                    <div class="text-center">
                        <div class="text-4xl mb-3">⚽</div>
                        <div class="text-2xl font-bold text-[#1a2b4c]">104</div>
                        <div class="text-gray-600">Matches</div>
                    </div>
                    <div class="text-center">
                        <div class="text-4xl mb-3">🏆</div>
                        <div class="text-2xl font-bold text-[#1a2b4c]">39</div>
                        <div class="text-gray-600">Days</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Latest News Section (New Addition) -->
        <section class="py-16 bg-gray-50">
            <div class="container mx-auto px-4">
                <h2 class="text-3xl font-bold text-center mb-12">Latest News</h2>
                <div class="grid md:grid-cols-3 gap-6">
                    <div v-for="news in latestNews" :key="news.id"
                         class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition">
                        <div class="h-48 bg-gradient-to-r from-[#1a2b4c] to-[#2c3e66] flex items-center justify-center">
                            <div class="text-6xl">{{ news.icon }}</div>
                        </div>
                        <div class="p-6">
                            <div class="text-sm text-[#e74c3c] font-semibold mb-2">{{ news.date }}</div>
                            <h3 class="text-xl font-bold mb-2">{{ news.title }}</h3>
                            <p class="text-gray-600 mb-4">{{ news.excerpt }}</p>
                            <button class="text-[#1a2b4c] font-semibold hover:text-[#e74c3c] transition">
                                Read More →
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
</template>

<script>
export default {
    name: 'Home',
    data() {
        return {
            countdown: {
                days: 0,
                hours: 0,
                minutes: 0,
                seconds: 0
            },
            featuredMatches: [
                {
                    id: 1,
                    team1: { name: 'Mexico', flag: '🇲🇽' },
                    team2: { name: 'New Zealand', flag: '🇳🇿' },
                    stadium: 'Estadio Azteca, Mexico City',
                    date: 'June 11, 2026',
                    time: '16:00 CST',
                    stage: 'Opening Match'
                },
                {
                    id: 2,
                    team1: { name: 'USA', flag: '🇺🇸' },
                    team2: { name: 'TBD', flag: '❓' },
                    stadium: 'SoFi Stadium, Los Angeles',
                    date: 'June 11, 2026',
                    time: '20:00 PST',
                    stage: 'Group Stage'
                },
                {
                    id: 3,
                    team1: { name: 'Brazil', flag: '🇧🇷' },
                    team2: { name: 'Argentina', flag: '🇦🇷' },
                    stadium: 'MetLife Stadium, New Jersey',
                    date: 'July 19, 2026',
                    time: '18:00 EST',
                    stage: 'Final'
                }
            ],
            hosts: [
                { name: 'United States', flag: '🇺🇸', cities: 11, stadiums: 11 },
                { name: 'Canada', flag: '🇨🇦', cities: 3, stadiums: 3 },
                { name: 'Mexico', flag: '🇲🇽', cities: 3, stadiums: 3 }
            ],
            latestNews: [
                {
                    id: 1,
                    icon: '🎫',
                    date: 'June 1, 2026',
                    title: 'Ticket Sales Now Open',
                    excerpt: 'Secure your seats for the biggest sporting event in the world. Limited tickets available for all matches.'
                },
                {
                    id: 2,
                    icon: '🏟️',
                    date: 'May 28, 2026',
                    title: 'Stadium Preparations Complete',
                    excerpt: 'All 16 host stadiums are ready for the tournament with state-of-the-art facilities.'
                },
                {
                    id: 3,
                    icon: '⚽',
                    date: 'May 25, 2026',
                    title: 'Official Match Ball Revealed',
                    excerpt: 'FIFA unveils the official match ball for the 2026 World Cup with cutting-edge technology.'
                }
            ],
            timer: null
        }
    },
    mounted() {
        this.updateCountdown();
        this.timer = setInterval(this.updateCountdown, 1000);
    },
    beforeUnmount() {
        if (this.timer) {
            clearInterval(this.timer);
        }
    },
    methods: {
        updateCountdown() {
            const targetDate = new Date('June 11, 2026 16:00:00').getTime();
            const now = new Date().getTime();
            const difference = targetDate - now;

            if (difference > 0) {
                this.countdown.days = Math.floor(difference / (1000 * 60 * 60 * 24));
                this.countdown.hours = Math.floor((difference % (24 * 60 * 60 * 1000)) / (1000 * 60 * 60));
                this.countdown.minutes = Math.floor((difference % (60 * 60 * 1000)) / (1000 * 60));
                this.countdown.seconds = Math.floor((difference % (60 * 1000)) / 1000);
            }
        }
    }
}
</script>

<style scoped>
@keyframes fade-in {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes slide-up {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
}

.animate-fade-in {
    animation: fade-in 1s ease-out;
}

.animate-slide-up {
    animation: slide-up 0.8s ease-out;
}

.animation-delay-200 {
    animation-delay: 0.2s;
}
</style>
