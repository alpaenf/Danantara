import { defineStore } from 'pinia';
import api from '@/services/api';

export const useProjectStore = defineStore('project', {
    state: () => ({
        projects: [],
        currentProject: null,
        mapProjects: [],
        pagination: null,
        loading: false,
        error: null
    }),

    actions: {
        async fetchProjects(params = {}) {
            this.loading = true;
            this.error = null;
            try {
                const response = await api.getProjects(params);
                this.projects = response.data.data;
                this.pagination = {
                    current_page: response.data.current_page,
                    last_page: response.data.last_page,
                    per_page: response.data.per_page,
                    total: response.data.total
                };
            } catch (error) {
                this.error = error.message;
                console.error('Error fetching projects:', error);
            } finally {
                this.loading = false;
            }
        },

        async fetchProject(slug) {
            this.loading = true;
            this.error = null;
            try {
                const response = await api.getProject(slug);
                this.currentProject = response.data;
            } catch (error) {
                this.error = error.message;
                console.error('Error fetching project:', error);
            } finally {
                this.loading = false;
            }
        },

        async fetchMapProjects() {
            this.loading = true;
            this.error = null;
            try {
                const response = await api.getProjectsMap();
                this.mapProjects = response.data;
            } catch (error) {
                this.error = error.message;
                console.error('Error fetching map projects:', error);
            } finally {
                this.loading = false;
            }
        }
    }
});
