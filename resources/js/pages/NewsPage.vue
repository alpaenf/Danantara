<template>
  <div class="min-h-screen bg-gray-50">
    <!-- Hero Header -->
    <div class="relative bg-gradient-to-br from-primary-900 via-primary-800 to-primary-700 text-white py-20 overflow-hidden">
      <!-- Animated Background Elements -->
      <div class="absolute inset-0 overflow-hidden">
        <div class="absolute -top-40 -right-40 w-96 h-96 bg-white/5 rounded-full blur-3xl animate-pulse"></div>
        <div class="absolute -bottom-40 -left-40 w-96 h-96 bg-gold-500/10 rounded-full blur-3xl animate-pulse delay-1000"></div>
      </div>

      <div class="container-custom relative z-10">
        <div class="max-w-3xl">
          <div class="inline-block px-4 py-2 bg-white/10 backdrop-blur-sm rounded-full mb-6" data-aos="fade-up">
            <span class="text-sm font-medium">Berita & Informasi</span>
          </div>
          
          <h1 class="text-5xl font-display font-bold mb-6" data-aos="fade-up" data-aos-delay="100">
            Berita Terkini
          </h1>
          
          <p class="text-xl text-gray-200 leading-relaxed" data-aos="fade-up" data-aos-delay="200">
            Informasi terbaru seputar perkembangan proyek, pencapaian, dan tata kelola Danantara Indonesia
          </p>
        </div>
      </div>
    </div>

    <div class="container-custom py-12">
      <!-- Category Filter -->
      <div class="bg-white rounded-xl shadow-sm p-6 mb-8" data-aos="fade-up">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Filter Kategori</h3>
        <div class="flex flex-wrap gap-3">
          <button
            @click="filters.category = null; loadNews()"
            :class="[
              'px-5 py-2.5 rounded-lg font-medium transition-all duration-200',
              filters.category === null || filters.category === '' 
                ? 'bg-primary-900 text-white shadow-md' 
                : 'bg-gray-100 text-gray-700 hover:bg-gray-200'
            ]"
          >
            Semua Berita
          </button>
          <button
            v-for="cat in categories"
            :key="cat.value"
            @click="filters.category = cat.value; loadNews()"
            :class="[
              'px-5 py-2.5 rounded-lg font-medium transition-all duration-200',
              filters.category === cat.value 
                ? 'bg-primary-900 text-white shadow-md' 
                : 'bg-gray-100 text-gray-700 hover:bg-gray-200'
            ]"
          >
            {{ cat.label }}
          </button>
        </div>
      </div>

      <!-- News Grid -->
      <div v-if="!newsStore.loading && newsStore.news.length > 0">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
          <router-link
            v-for="(item, index) in newsStore.news"
            :key="item.id"
            :to="`/berita/${item.slug}`"
            class="group bg-white rounded-xl shadow-sm overflow-hidden hover:shadow-xl transition-all duration-300"
            data-aos="fade-up"
            :data-aos-delay="(index % 3) * 100"
          >
            <!-- Image -->
            <div class="relative h-52 bg-gradient-to-br from-gray-200 to-gray-300 overflow-hidden">
              <img
                v-if="item.featured_image"
                :src="item.featured_image"
                :alt="item.title"
                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
              />
              <div v-else class="w-full h-full flex items-center justify-center">
                <svg class="w-20 h-20 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                </svg>
              </div>
              <div class="absolute top-4 left-4">
                <span :class="[
                  'px-3 py-1.5 rounded-lg text-xs font-semibold backdrop-blur-sm',
                  getCategoryColor(item.category)
                ]">
                  {{ getCategoryLabel(item.category) }}
                </span>
              </div>
            </div>

            <!-- Content -->
            <div class="p-6">
              <div class="flex items-center text-sm text-gray-500 mb-3">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                {{ formatDate(item.published_at) }}
              </div>
              
              <h3 class="text-xl font-bold text-gray-900 mb-3 line-clamp-2 group-hover:text-primary-900 transition-colors">
                {{ item.title }}
              </h3>
              
              <p class="text-gray-600 text-sm line-clamp-3 mb-4">
                {{ item.excerpt }}
              </p>

              <div class="flex items-center text-primary-900 font-semibold text-sm group-hover:gap-2 transition-all">
                <span>Baca Selengkapnya</span>
                <svg class="w-4 h-4 ml-1 group-hover:ml-0 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
              </div>
            </div>
          </router-link>
        </div>

        <!-- Pagination -->
        <div v-if="newsStore.pagination && newsStore.pagination.last_page > 1" 
             class="flex justify-center mt-12" data-aos="fade-up">
          <div class="flex gap-2">
            <button
              v-for="page in newsStore.pagination.last_page"
              :key="page"
              @click="loadNews(page)"
              :class="[
                'px-5 py-2.5 rounded-lg font-medium transition-all duration-200',
                page === newsStore.pagination.current_page
                  ? 'bg-primary-900 text-white shadow-md'
                  : 'bg-white text-gray-700 hover:bg-gray-100 shadow-sm'
              ]"
            >
              {{ page }}
            </button>
          </div>
        </div>
      </div>

      <!-- Loading State -->
      <div v-if="newsStore.loading" class="flex flex-col items-center justify-center py-20">
        <div class="animate-spin rounded-full h-16 w-16 border-4 border-gray-200 border-t-primary-900 mb-4"></div>
        <p class="text-gray-500">Memuat berita...</p>
      </div>

      <!-- Empty State -->
      <div v-if="!newsStore.loading && newsStore.news.length === 0" class="text-center py-20" data-aos="fade-up">
        <div class="inline-flex items-center justify-center w-20 h-20 bg-gray-100 rounded-full mb-4">
          <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
          </svg>
        </div>
        <h3 class="text-xl font-semibold text-gray-900 mb-2">Tidak Ada Berita</h3>
        <p class="text-gray-500">Belum ada berita yang dipublikasikan untuk kategori ini.</p>
      </div>
    </div>
  </div>
</template>

<script setup>
import { onMounted, reactive } from 'vue';
import { defineStore } from 'pinia';
import api from '@/services/api';

const newsStore = defineStore('news', {
  state: () => ({
    news: [],
    currentNews: null,
    pagination: null,
    loading: false,
    error: null
  }),
  actions: {
    async fetchNews(params = {}) {
      this.loading = true;
      this.error = null;
      try {
        const response = await api.getNews(params);
        this.news = response.data.data;
        this.pagination = {
          current_page: response.data.current_page,
          last_page: response.data.last_page,
          per_page: response.data.per_page,
          total: response.data.total
        };
      } catch (error) {
        this.error = error.message;
        console.error('Error fetching news:', error);
      } finally {
        this.loading = false;
      }
    }
  }
})();

const categories = [
  { value: 'announcement', label: 'Pengumuman' },
  { value: 'progress', label: 'Kemajuan Proyek' },
  { value: 'achievement', label: 'Pencapaian' },
  { value: 'investment', label: 'Investasi' },
  { value: 'other', label: 'Lainnya' }
];

const filters = reactive({
  category: null,
  search: ''
});

const loadNews = (page = 1) => {
  const params = {
    page,
    per_page: 9
  };
  
  // Only add category filter if it's not null or empty
  if (filters.category) {
    params.category = filters.category;
  }
  
  if (filters.search) {
    params.search = filters.search;
  }
  
  newsStore.fetchNews(params);
};

onMounted(() => {
  loadNews();
});

const formatDate = (date) => {
  return new Date(date).toLocaleDateString('id-ID', {
    year: 'numeric',
    month: 'long',
    day: 'numeric',
  });
};

const getCategoryLabel = (category) => {
  const cat = categories.find(c => c.value === category);
  return cat ? cat.label : category;
};

const getCategoryColor = (category) => {
  const colors = {
    'announcement': 'bg-blue-500/90 text-white',
    'progress': 'bg-green-500/90 text-white',
    'achievement': 'bg-purple-500/90 text-white',
    'investment': 'bg-gold-500/90 text-white',
    'other': 'bg-gray-500/90 text-white'
  };
  return colors[category] || colors.other;
};
</script>
