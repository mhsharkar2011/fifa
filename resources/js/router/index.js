import { createRouter, createWebHistory } from 'vue-router';

// Public routes
import Home from '../views/Home.vue';
import Fixtures from '../views/Fixtures.vue';
import Groups from '../views/Groups.vue';
import Knockout from '../views/Knockout.vue';
import Stadiums from '../views/Stadiums.vue';
import Statistics from '../views/Statistics.vue';

// Admin routes
import AdminLayout from '../components/Admin/AdminLayout.vue';
import AdminLogin from '../views/Admin/Login.vue';
import AdminDashboard from '../views/Admin/Dashboard.vue';
import AdminTeams from '../views/Admin/Teams.vue';
import AdminStadiums from '../views/Admin/Stadiums.vue';
import AdminMatches from '../views/Admin/Matches.vue';
import AdminGroups from '../views/Admin/Groups.vue';
import AdminStatistics from '../views/Admin/Statistics.vue';

const routes = [
    // Public routes
    { path: '/', name: 'home', component: Home },
    { path: '/fixtures', name: 'fixtures', component: Fixtures },
    { path: '/groups', name: 'groups', component: Groups },
    { path: '/knockout', name: 'knockout', component: Knockout },
    { path: '/stadiums', name: 'stadiums', component: Stadiums },
    { path: '/statistics', name: 'statistics', component: Statistics },

    // Admin routes
    { path: '/admin/login', name: 'admin.login', component: AdminLogin, meta: { guest: true } },
    {
        path: '/admin',
        component: AdminLayout,
        meta: { requiresAuth: true },
        children: [
            { path: 'dashboard', name: 'admin.dashboard', component: AdminDashboard },
            { path: 'teams', name: 'admin.teams', component: AdminTeams },
            { path: 'stadiums', name: 'admin.stadiums', component: AdminStadiums },
            { path: 'matches', name: 'admin.matches', component: AdminMatches },
            { path: 'groups', name: 'admin.groups', component: AdminGroups },
            { path: 'statistics', name: 'admin.statistics', component: AdminStatistics },
            { path: '', redirect: '/admin/dashboard' }
        ]
    }
];

const router = createRouter({
    history: createWebHistory(),
    routes
});

// Navigation guard
router.beforeEach((to, from, next) => {
    const isAuthenticated = localStorage.getItem('admin_token');

    if (to.meta.requiresAuth && !isAuthenticated) {
        next('/admin/login');
    } else if (to.meta.guest && isAuthenticated) {
        next('/admin/dashboard');
    } else {
        next();
    }
});

export default router;
