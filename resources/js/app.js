import { createApp } from 'vue';
import { createRouter, createWebHistory } from 'vue-router';
import App from './App.vue';

// Import components
import Home from './views/Home.vue';
import Fixtures from './views/Fixtures.vue';
import Groups from './views/Groups.vue';
import Knockout from './views/Knockout.vue';
import Stadiums from './views/Stadiums.vue';
import Statistics from './views/Statistics.vue';

const routes = [
    { path: '/', name: 'home', component: Home },
    { path: '/fixtures', name: 'fixtures', component: Fixtures },
    { path: '/groups', name: 'groups', component: Groups },
    { path: '/knockout', name: 'knockout', component: Knockout },
    { path: '/stadiums', name: 'stadiums', component: Stadiums },
    { path: '/statistics', name: 'statistics', component: Statistics },
];

const router = createRouter({
    history: createWebHistory(),
    routes,
});

const app = createApp(App);
app.use(router);
app.mount('#app');
