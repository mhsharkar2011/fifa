import api from './api';

export const teamService = {
    getTeams() {
        return api.get('/teams');
    },

    getTeam(id) {
        return api.get(`/teams/${id}`);
    },

    createTeam(data) {
        return api.post('/teams', data);
    },

    updateTeam(id, data) {
        return api.put(`/teams/${id}`, data);
    },

    deleteTeam(id) {
        return api.delete(`/teams/${id}`);
    }
};
