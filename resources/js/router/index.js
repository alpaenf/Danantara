import { createRouter, createWebHistory } from 'vue-router';
import MainLayout from '@/layouts/MainLayout.vue';
import HomePage from '@/pages/HomePage.vue';
import ProjectsPage from '@/pages/ProjectsPage.vue';
import ProjectDetailPage from '@/pages/ProjectDetailPage.vue';
import ProjectMapPage from '@/pages/ProjectMapPage.vue';
import NewsPage from '@/pages/NewsPage.vue';
import NewsDetailPage from '@/pages/NewsDetailPage.vue';
import ReportsPage from '@/pages/ReportsPage.vue';
import AboutPage from '@/pages/AboutPage.vue';
import ContactPage from '@/pages/ContactPage.vue';
import FaqPage from '@/pages/FaqPage.vue';

const routes = [
    {
        path: '/',
        component: MainLayout,
        children: [
            {
                path: '',
                name: 'home',
                component: HomePage,
                meta: { title: 'Beranda' }
            },
            {
                path: '/proyek',
                name: 'projects',
                component: ProjectsPage,
                meta: { title: 'Portofolio Proyek' }
            },
            {
                path: '/proyek/:slug',
                name: 'project-detail',
                component: ProjectDetailPage,
                meta: { title: 'Detail Proyek' }
            },
            {
                path: '/peta-proyek',
                name: 'project-map',
                component: ProjectMapPage,
                meta: { title: 'Peta Proyek Interaktif' }
            },
            {
                path: '/berita',
                name: 'news',
                component: NewsPage,
                meta: { title: 'Berita & Governance' }
            },
            {
                path: '/berita/:slug',
                name: 'news-detail',
                component: NewsDetailPage,
                meta: { title: 'Detail Berita' }
            },
            {
                path: '/laporan',
                name: 'reports',
                component: ReportsPage,
                meta: { title: 'Laporan Publik' }
            },
            {
                path: '/tentang',
                name: 'about',
                component: AboutPage,
                meta: { title: 'Tentang Kami' }
            },
            {
                path: '/kontak',
                name: 'contact',
                component: ContactPage,
                meta: { title: 'Hubungi Kami' }
            },
            {
                path: '/faq',
                name: 'faq',
                component: FaqPage,
                meta: { title: 'FAQ - Pertanyaan yang Sering Diajukan' }
            }
        ]
    }
];

const router = createRouter({
    history: createWebHistory(),
    routes,
    scrollBehavior(to, from, savedPosition) {
        if (savedPosition) {
            return savedPosition;
        } else {
            return { top: 0, behavior: 'smooth' };
        }
    }
});

router.beforeEach((to, from, next) => {
    document.title = `${to.meta.title ? to.meta.title + ' - ' : ''}Danantara Indonesia`;
    next();
});

export default router;
