<template>
  <div class="min-h-screen bg-gray-50">
    <!-- Hero Section -->
    <section class="relative overflow-hidden bg-white">
      <div class="absolute inset-0 bg-gradient-to-br from-primary-50 via-white to-gold-50 opacity-60"></div>
      <div class="container-custom relative z-10 py-32">
        <div class="max-w-4xl mx-auto text-center">
          <div class="inline-block mb-6" data-aos="fade-down">
            <span class="text-sm font-semibold text-primary-600 bg-primary-50 px-4 py-2 rounded-full">
              Platform Transparansi Investasi Nasional
            </span>
          </div>
          <h1 class="text-6xl md:text-7xl font-display font-bold mb-6 bg-gradient-to-r from-primary-900 via-primary-700 to-gold-600 bg-clip-text text-transparent leading-tight" data-aos="fade-up" data-aos-delay="100">
            Danantara Indonesia
          </h1>
          <p class="text-xl md:text-2xl text-gray-600 mb-12 max-w-2xl mx-auto leading-relaxed" data-aos="fade-up" data-aos-delay="200">
            Membangun transparansi dan akuntabilitas investasi nasional untuk Indonesia yang lebih maju
          </p>
          <div class="flex flex-col sm:flex-row gap-4 justify-center" data-aos="fade-up" data-aos-delay="300">
            <router-link
              to="/proyek"
              class="inline-flex items-center justify-center bg-primary-900 hover:bg-primary-800 text-white font-semibold py-4 px-8 rounded-xl transition-all transform hover:scale-105 shadow-lg hover:shadow-xl"
            >
              Jelajahi Proyek
              <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
              </svg>
            </router-link>
            <router-link
              to="/laporan"
              class="inline-flex items-center justify-center bg-white hover:bg-gray-50 text-primary-900 font-semibold py-4 px-8 rounded-xl transition-all border-2 border-primary-200 hover:border-primary-300 shadow-md"
            >
              Unduh Laporan
            </router-link>
          </div>
        </div>
      </div>
      <!-- Decorative Elements -->
      <div class="absolute top-20 left-10 w-72 h-72 bg-primary-200 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-pulse"></div>
      <div class="absolute bottom-20 right-10 w-72 h-72 bg-gold-200 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-pulse" style="animation-delay: 1s;"></div>
    </section>

    <!-- Stats Section -->
    <section class="py-20 -mt-16 relative z-20">
      <div class="container-custom">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6" v-if="dashboardStore.stats">
          <div class="bg-white p-6 rounded-2xl shadow-lg hover:shadow-2xl transition-all transform hover:-translate-y-1" data-aos="fade-up" data-aos-delay="100">
            <div class="flex items-center justify-center mb-4">
              <div class="p-4 bg-primary-100 rounded-2xl">
                <svg class="w-8 h-8 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
              </div>
            </div>
            <div class="text-center">
              <div class="text-2xl font-bold text-gray-900 mb-1">{{ formatShortCurrency(dashboardStore.stats.total_investment) }}</div>
              <div class="text-sm text-gray-500 font-medium">Total Investasi</div>
            </div>
          </div>
          
          <div class="bg-white p-6 rounded-2xl shadow-lg hover:shadow-2xl transition-all transform hover:-translate-y-1" data-aos="fade-up" data-aos-delay="200">
            <div class="flex items-center justify-center mb-4">
              <div class="p-4 bg-gold-100 rounded-2xl">
                <svg class="w-8 h-8 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
              </div>
            </div>
            <div class="text-center">
              <div class="text-2xl font-bold text-gray-900 mb-1">{{ dashboardStore.stats.total_projects }}</div>
              <div class="text-sm text-gray-500 font-medium">Total Proyek</div>
            </div>
          </div>
          
          <div class="bg-white p-6 rounded-2xl shadow-lg hover:shadow-2xl transition-all transform hover:-translate-y-1" data-aos="fade-up" data-aos-delay="300">
            <div class="flex items-center justify-center mb-4">
              <div class="p-4 bg-green-100 rounded-2xl">
                <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
              </div>
            </div>
            <div class="text-center">
              <div class="text-2xl font-bold text-gray-900 mb-1">{{ dashboardStore.stats.active_projects }}</div>
              <div class="text-sm text-gray-500 font-medium">Proyek Aktif</div>
            </div>
          </div>
          
          <div class="bg-white p-6 rounded-2xl shadow-lg hover:shadow-2xl transition-all transform hover:-translate-y-1" data-aos="fade-up" data-aos-delay="400">
            <div class="flex items-center justify-center mb-4">
              <div class="p-4 bg-blue-100 rounded-2xl">
                <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
              </div>
            </div>
            <div class="text-center">
              <div class="text-2xl font-bold text-gray-900 mb-1">{{ dashboardStore.stats.completed_projects }}</div>
              <div class="text-sm text-gray-500 font-medium">Proyek Selesai</div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Featured Projects -->
    <section class="py-24 bg-white">
      <div class="container-custom">
        <div class="text-center mb-16" data-aos="fade-up">
          <h2 class="text-4xl md:text-5xl font-display font-bold text-gray-900 mb-4">
            Proyek Unggulan
          </h2>
          <p class="text-lg text-gray-600 max-w-2xl mx-auto">
            Jelajahi proyek-proyek strategis yang sedang berjalan di berbagai sektor
          </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8" v-if="dashboardStore.recentProjects && dashboardStore.recentProjects.length > 0">
          <router-link
            v-for="(project, index) in dashboardStore.recentProjects.slice(0, 3)"
            :key="project.id"
            :to="`/proyek/${project.slug}`"
            class="group bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2"
            data-aos="fade-up"
            :data-aos-delay="index * 100"
          >
            <div class="relative overflow-hidden h-64 bg-gradient-to-br from-gray-200 to-gray-300">
              <img 
                v-if="project.featured_image"
                :src="project.featured_image" 
                :alt="project.title" 
                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
              >
              <div v-else class="w-full h-full flex items-center justify-center">
                <svg class="w-24 h-24 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
              </div>
              <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/20 to-transparent"></div>
              <div class="absolute bottom-4 left-4 right-4">
                <span class="inline-block bg-gold-500 text-white text-xs font-semibold px-3 py-1 rounded-full mb-2">
                  {{ project.status }}
                </span>
              </div>
            </div>
            <div class="p-6">
              <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-primary-700 transition-colors line-clamp-2">
                {{ project.title }}
              </h3>
              <p class="text-gray-600 text-sm mb-4 line-clamp-3">
                {{ project.description }}
              </p>
              <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                <div>
                  <div class="text-xs text-gray-500 mb-1">Nilai Investasi</div>
                  <div class="text-lg font-bold text-primary-700">{{ formatCurrency(project.investment_value) }}</div>
                </div>
                <svg class="w-6 h-6 text-primary-600 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
              </div>
            </div>
          </router-link>
        </div>
        
        <div v-else class="grid grid-cols-1 md:grid-cols-3 gap-8">
          <div v-for="i in 3" :key="i" class="animate-pulse">
            <div class="bg-gray-200 rounded-2xl h-64 mb-4"></div>
            <div class="bg-gray-200 h-6 rounded mb-2"></div>
            <div class="bg-gray-200 h-4 rounded w-3/4"></div>
          </div>
        </div>

        <div class="text-center mt-12" data-aos="fade-up">
          <router-link
            to="/proyek"
            class="inline-flex items-center text-primary-700 font-semibold hover:text-primary-900 transition-colors group"
          >
            Lihat Semua Proyek
            <svg class="w-5 h-5 ml-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
            </svg>
          </router-link>
        </div>
      </div>
    </section>

    <!-- Latest News -->
    <section class="py-24 bg-gray-50">
      <div class="container-custom">
        <div class="text-center mb-16" data-aos="fade-up">
          <h2 class="text-4xl md:text-5xl font-display font-bold text-gray-900 mb-4">
            Berita Terkini
          </h2>
          <p class="text-lg text-gray-600 max-w-2xl mx-auto">
            Update terbaru seputar program dan kegiatan Danantara Indonesia
          </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8" v-if="dashboardStore.recentNews && dashboardStore.recentNews.length > 0">
          <router-link
            v-for="(news, index) in dashboardStore.recentNews.slice(0, 3)"
            :key="news.id"
            :to="`/berita/${news.slug}`"
            class="group bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-2xl transition-all duration-300"
            data-aos="fade-up"
            :data-aos-delay="index * 100"
          >
            <div class="relative overflow-hidden h-56 bg-gradient-to-br from-gray-200 to-gray-300">
              <img 
                v-if="news.featured_image"
                :src="news.featured_image" 
                :alt="news.title" 
                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
              >
              <div v-else class="w-full h-full flex items-center justify-center">
                <svg class="w-20 h-20 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                </svg>
              </div>
              <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
            </div>
            <div class="p-6">
              <div class="flex items-center text-xs text-gray-500 mb-3">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                {{ formatDate(news.published_at) }}
              </div>
              <h3 class="text-lg font-bold text-gray-900 mb-3 group-hover:text-primary-700 transition-colors line-clamp-2">
                {{ news.title }}
              </h3>
              <p class="text-gray-600 text-sm line-clamp-3 mb-4">
                {{ news.excerpt }}
              </p>
              <div class="flex items-center text-primary-600 font-semibold text-sm group-hover:text-primary-700">
                Baca Selengkapnya
                <svg class="w-4 h-4 ml-1 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
              </div>
            </div>
          </router-link>
        </div>
        
        <div v-else class="grid grid-cols-1 md:grid-cols-3 gap-8">
          <div v-for="i in 3" :key="i" class="animate-pulse">
            <div class="bg-gray-200 rounded-2xl h-56 mb-4"></div>
            <div class="bg-gray-200 h-4 rounded mb-2 w-1/3"></div>
            <div class="bg-gray-200 h-6 rounded mb-2"></div>
            <div class="bg-gray-200 h-4 rounded w-3/4"></div>
          </div>
        </div>

        <div class="text-center mt-12" data-aos="fade-up">
          <router-link
            to="/berita"
            class="inline-flex items-center text-primary-700 font-semibold hover:text-primary-900 transition-colors group"
          >
            Lihat Semua Berita
            <svg class="w-5 h-5 ml-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
            </svg>
          </router-link>
        </div>
      </div>
    </section>

    <!-- CTA Section -->
    <section class="py-24 bg-gradient-to-br from-primary-900 via-primary-800 to-primary-700 text-white relative overflow-hidden">
      <div class="absolute inset-0 opacity-10">
        <div class="absolute top-0 left-0 w-96 h-96 bg-white rounded-full mix-blend-overlay filter blur-3xl animate-pulse"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-gold-300 rounded-full mix-blend-overlay filter blur-3xl animate-pulse" style="animation-delay: 2s;"></div>
      </div>
      <div class="container-custom relative z-10">
        <div class="max-w-3xl mx-auto text-center" data-aos="fade-up">
          <h2 class="text-4xl md:text-5xl font-display font-bold mb-6">
            Akses Informasi Investasi Secara Transparan
          </h2>
          <p class="text-xl text-primary-100 mb-10">
            Download laporan lengkap, lihat peta proyek interaktif, dan pantau perkembangan investasi nasional secara real-time
          </p>
          <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <router-link
              to="/laporan"
              class="inline-flex items-center justify-center bg-white text-primary-900 font-semibold py-4 px-8 rounded-xl transition-all transform hover:scale-105 shadow-xl"
            >
              <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
              </svg>
              Unduh Laporan
            </router-link>
            <router-link
              to="/peta-proyek"
              class="inline-flex items-center justify-center bg-primary-800 hover:bg-primary-700 text-white font-semibold py-4 px-8 rounded-xl transition-all border-2 border-primary-600"
            >
              <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
              </svg>
              Lihat Peta Proyek
            </router-link>
          </div>
        </div>
      </div>
    </section>
  </div>
</template>

<script setup>
import { onMounted } from 'vue';
import { useDashboardStore } from '../stores/dashboard';
import AOS from 'aos';

const dashboardStore = useDashboardStore();

const formatCurrency = (value) => {
  if (!value) return 'Rp 0';
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    minimumFractionDigits: 0,
    maximumFractionDigits: 0,
  }).format(value);
};

const formatShortCurrency = (value) => {
  if (!value) return 'Rp 0';
  const trillion = 1000000000000;
  const billion = 1000000000;
  
  if (value >= trillion) {
    return `Rp ${(value / trillion).toFixed(1)} T`;
  } else if (value >= billion) {
    return `Rp ${(value / billion).toFixed(1)} M`;
  }
  
  return formatCurrency(value);
};

const formatDate = (date) => {
  if (!date) return '';
  return new Date(date).toLocaleDateString('id-ID', {
    year: 'numeric',
    month: 'long',
    day: 'numeric',
  });
};

onMounted(async () => {
  AOS.init({
    duration: 800,
    once: true,
    offset: 50,
  });
  
  await dashboardStore.fetchDashboard();
});
</script>
