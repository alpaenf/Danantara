import { defineStore } from 'pinia';
import api from '@/services/api';

export const useDashboardStore = defineStore('dashboard', {
    state: () => ({
        stats: null,
        charts: null,
        recentProjects: [],
        featuredProjects: [],
        recentNews: [],
        loading: false,
        error: null
    }),

    actions: {
        async fetchDashboard() {
            this.loading = true;
            this.error = null;
            try {
                const response = await api.getDashboard();
                this.stats = response.data.stats;
                this.charts = response.data.charts;
                this.recentProjects = response.data.recent_projects;
                this.featuredProjects = response.data.featured_projects;
                this.recentNews = response.data.latest_news;
            } catch (error) {
                this.error = error.message;
                console.error('Error fetching dashboard:', error);
            } finally {
                this.loading = false;
            }
        },

        async fetchStats() {
            try {
                const response = await api.get('/dashboard');
                this.stats = response.data.stats || response.data;
            } catch (error) {
                console.error('Error fetching stats:', error);
            }
        },

        async fetchRecentProjects() {
            try {
                const response = await api.get('/projects', { params: { limit: 6 } });
                this.recentProjects = response.data.data || response.data;
            } catch (error) {
                console.error('Error fetching recent projects:', error);
            }
        },

        async fetchRecentNews() {
            try {
                const response = await api.get('/news', { params: { limit: 6 } });
                this.recentNews = response.data.data || response.data;
            } catch (error) {
                console.error('Error fetching recent news:', error);
            }
        }
    }
});
