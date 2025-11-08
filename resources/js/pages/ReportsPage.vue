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
            <span class="text-sm font-medium">Transparansi & Akuntabilitas</span>
          </div>
          
          <h1 class="text-5xl font-display font-bold mb-6" data-aos="fade-up" data-aos-delay="100">
            Laporan Publik
          </h1>
          
          <p class="text-xl text-gray-200 leading-relaxed" data-aos="fade-up" data-aos-delay="200">
            Akses laporan keuangan, keberlanjutan, dan transparansi proyek investasi nasional dalam format PDF
          </p>
        </div>
      </div>
    </div>

    <div class="container-custom py-12">
      <!-- Filters -->
      <div class="bg-white rounded-xl shadow-sm p-6 mb-8" data-aos="fade-up">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Filter Laporan</h3>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
          <select
            v-model="filters.type"
            @change="loadReports()"
            class="px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all"
          >
            <option value="">Semua Tipe Laporan</option>
            <option value="annual">Laporan Tahunan</option>
            <option value="quarterly">Laporan Kuartalan</option>
            <option value="financial">Laporan Keuangan</option>
            <option value="sustainability">Laporan Keberlanjutan</option>
          </select>
          
          <select
            v-model="filters.year"
            @change="loadReports()"
            class="px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all"
          >
            <option value="">Semua Tahun</option>
            <option v-for="year in availableYears" :key="year" :value="year">
              {{ year }}
            </option>
          </select>
          
          <button
            @click="filters.type = ''; filters.year = ''; loadReports()"
            class="px-6 py-3 border-2 border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-all font-medium"
          >
            Reset Filter
          </button>
          
          <button
            @click="loadReports()"
            class="px-6 py-3 bg-primary-900 text-white rounded-lg hover:bg-primary-800 transition-all font-medium shadow-md flex items-center justify-center gap-2"
          >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
            Cari Laporan
          </button>
        </div>
      </div>

      <!-- Stats Summary -->
      <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-gradient-to-br from-blue-500 to-blue-600 text-white p-6 rounded-xl shadow-md" data-aos="fade-up">
          <div class="flex items-center justify-between mb-2">
            <svg class="w-10 h-10 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
          </div>
          <div class="text-3xl font-bold mb-1">24</div>
          <div class="text-sm opacity-90">Total Laporan</div>
        </div>
        
        <div class="bg-gradient-to-br from-green-500 to-green-600 text-white p-6 rounded-xl shadow-md" data-aos="fade-up" data-aos-delay="100">
          <div class="flex items-center justify-between mb-2">
            <svg class="w-10 h-10 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
          </div>
          <div class="text-3xl font-bold mb-1">2025</div>
          <div class="text-sm opacity-90">Tahun Terbaru</div>
        </div>
        
        <div class="bg-gradient-to-br from-purple-500 to-purple-600 text-white p-6 rounded-xl shadow-md" data-aos="fade-up" data-aos-delay="200">
          <div class="flex items-center justify-between mb-2">
            <svg class="w-10 h-10 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
          </div>
          <div class="text-3xl font-bold mb-1">8</div>
          <div class="text-sm opacity-90">Lap. Keuangan</div>
        </div>
        
        <div class="bg-gradient-to-br from-gold-500 to-gold-600 text-white p-6 rounded-xl shadow-md" data-aos="fade-up" data-aos-delay="300">
          <div class="flex items-center justify-between mb-2">
            <svg class="w-10 h-10 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
          </div>
          <div class="text-3xl font-bold mb-1">1.2K</div>
          <div class="text-sm opacity-90">Total Unduhan</div>
        </div>
      </div>

      <!-- Reports Grid -->
      <div v-if="!reportsStore.loading && reportsStore.reports.length > 0">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
          <div
            v-for="(report, index) in reportsStore.reports"
            :key="report.id"
            class="group bg-white rounded-xl shadow-sm overflow-hidden hover:shadow-xl transition-all duration-300"
            data-aos="fade-up"
            :data-aos-delay="(index % 3) * 100"
          >
            <!-- Cover Image -->
            <div class="relative h-56 bg-gradient-to-br from-gray-200 to-gray-300 overflow-hidden">
              <img
                v-if="report.cover_image"
                :src="report.cover_image"
                :alt="report.title"
                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
              />
              <div v-else class="w-full h-full flex items-center justify-center">
                <svg class="w-24 h-24 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
              </div>
              <div class="absolute top-4 left-4">
                <span :class="[
                  'px-3 py-1.5 rounded-lg text-xs font-semibold backdrop-blur-sm',
                  getTypeBadgeClass(report.type)
                ]">
                  {{ getTypeLabel(report.type) }}
                </span>
              </div>
            </div>

            <!-- Content -->
            <div class="p-6">
              <div class="flex items-center gap-3 text-sm text-gray-500 mb-3">
                <div class="flex items-center gap-1">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                  </svg>
                  <span>{{ report.year }}</span>
                </div>
                <span v-if="report.quarter" class="px-2 py-0.5 bg-gray-100 rounded text-xs font-medium">
                  Q{{ report.quarter }}
                </span>
              </div>
              
              <h3 class="text-lg font-bold text-gray-900 mb-2 line-clamp-2 group-hover:text-primary-900 transition-colors">
                {{ report.title }}
              </h3>
              
              <p class="text-gray-600 text-sm line-clamp-2 mb-4">
                {{ report.description }}
              </p>

              <button
                @click="downloadReport(report)"
                class="w-full bg-gradient-to-r from-gold-600 to-gold-700 hover:from-gold-700 hover:to-gold-800 text-white px-4 py-3 rounded-lg font-semibold transition-all flex items-center justify-center gap-2 shadow-md hover:shadow-lg"
              >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                        d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <span>Unduh PDF</span>
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- Loading State -->
      <div v-if="reportsStore.loading" class="flex flex-col items-center justify-center py-20">
        <div class="animate-spin rounded-full h-16 w-16 border-4 border-gray-200 border-t-primary-900 mb-4"></div>
        <p class="text-gray-500">Memuat laporan...</p>
      </div>

      <!-- Empty State -->
      <div v-if="!reportsStore.loading && reportsStore.reports.length === 0" class="text-center py-20" data-aos="fade-up">
        <div class="inline-flex items-center justify-center w-20 h-20 bg-gray-100 rounded-full mb-4">
          <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
          </svg>
        </div>
        <h3 class="text-xl font-semibold text-gray-900 mb-2">Tidak Ada Laporan</h3>
        <p class="text-gray-500">Belum ada laporan yang tersedia untuk filter yang dipilih.</p>
      </div>
    </div>
  </div>
</template>

<script setup>
import { onMounted, reactive, ref } from 'vue';
import { defineStore } from 'pinia';
import api from '@/services/api';

const reportsStore = defineStore('reports', {
  state: () => ({
    reports: [],
    currentReport: null,
    pagination: null,
    loading: false,
    error: null
  }),
  actions: {
    async fetchReports(params = {}) {
      this.loading = true;
      this.error = null;
      try {
        const response = await api.getReports(params);
        this.reports = response.data.data;
        this.pagination = {
          current_page: response.data.current_page,
          last_page: response.data.last_page,
          per_page: response.data.per_page,
          total: response.data.total
        };
      } catch (error) {
        this.error = error.message;
        console.error('Error fetching reports:', error);
      } finally {
        this.loading = false;
      }
    },
    async downloadReport(slug) {
      try {
        const response = await api.downloadReport(slug);
        const url = window.URL.createObjectURL(new Blob([response.data]));
        const link = document.createElement('a');
        link.href = url;
        link.setAttribute('download', `report-${slug}.pdf`);
        document.body.appendChild(link);
        link.click();
        link.remove();
      } catch (error) {
        console.error('Error downloading report:', error);
      }
    }
  }
})();

const availableYears = ref([]);

const filters = reactive({
  type: '',
  year: ''
});

const loadReports = (page = 1) => {
  const params = {
    page,
    per_page: 12
  };
  
  if (filters.type) {
    params.type = filters.type;
  }
  
  if (filters.year) {
    params.year = filters.year;
  }
  
  reportsStore.fetchReports(params);
};

const loadYears = async () => {
  try {
    const response = await api.getReportYears();
    availableYears.value = response.data;
  } catch (error) {
    console.error('Error loading years:', error);
    // Generate years from 2020 to current year if API fails
    const currentYear = new Date().getFullYear();
    availableYears.value = Array.from({ length: currentYear - 2019 }, (_, i) => currentYear - i);
  }
};

const downloadReport = (report) => {
  reportsStore.downloadReport(report.slug);
};

const getTypeLabel = (type) => {
  const labels = {
    annual: 'Tahunan',
    quarterly: 'Kuartalan',
    financial: 'Keuangan',
    sustainability: 'Keberlanjutan',
    other: 'Lainnya'
  };
  return labels[type] || type;
};

const getTypeBadgeClass = (type) => {
  const colors = {
    'annual': 'bg-blue-500/90 text-white',
    'quarterly': 'bg-green-500/90 text-white',
    'financial': 'bg-purple-500/90 text-white',
    'sustainability': 'bg-emerald-500/90 text-white',
    'other': 'bg-gray-500/90 text-white'
  };
  return colors[type] || colors.other;
};

onMounted(() => {
  loadReports();
  loadYears();
});
</script>
