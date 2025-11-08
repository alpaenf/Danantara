import axios from 'axios';

const api = axios.create({
    baseURL: '/api/v1',
    headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
    }
});

export default {
    // Dashboard
    getDashboard() {
        return api.get('/dashboard');
    },

    // Projects
    getProjects(params = {}) {
        return api.get('/projects', { params });
    },
    getProject(slug) {
        return api.get(`/projects/${slug}`);
    },
    getFeaturedProjects() {
        return api.get('/projects/featured');
    },
    getProjectsMap() {
        return api.get('/projects/map');
    },

    // News
    getNews(params = {}) {
        return api.get('/news', { params });
    },
    getNewsItem(slug) {
        return api.get(`/news/${slug}`);
    },
    getFeaturedNews() {
        return api.get('/news/featured');
    },

    // Reports
    getReports(params = {}) {
        return api.get('/reports', { params });
    },
    getReport(slug) {
        return api.get(`/reports/${slug}`);
    },
    downloadReport(slug) {
        return api.get(`/reports/${slug}/download`, { responseType: 'blob' });
    },
    getReportYears() {
        return api.get('/reports/years');
    },

    // Partners
    getPartners() {
        return api.get('/partners');
    },
    getPartnersByType(type) {
        return api.get(`/partners/type/${type}`);
    }
};
