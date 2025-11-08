<template>
  <div class="min-h-screen bg-gray-50">
    <!-- Hero Header -->
    <section class="relative bg-gradient-to-br from-primary-900 via-primary-800 to-primary-700 text-white py-24 overflow-hidden">
      <div class="absolute inset-0 opacity-10">
        <div class="absolute top-0 right-0 w-96 h-96 bg-gold-500 rounded-full filter blur-3xl animate-pulse"></div>
        <div class="absolute bottom-0 left-0 w-96 h-96 bg-blue-500 rounded-full filter blur-3xl animate-pulse" style="animation-delay: 1s;"></div>
      </div>
      
      <div class="container-custom relative z-10">
        <div class="max-w-3xl" data-aos="fade-up">
          <div class="inline-block mb-4 px-4 py-2 bg-gold-600/20 rounded-full backdrop-blur-sm">
            <span class="text-gold-400 font-semibold">{{ projectStore.total }} Proyek Investasi</span>
          </div>
          <h1 class="text-5xl md:text-6xl font-display font-bold mb-6 leading-tight">
            Portofolio Proyek Nasional
          </h1>
          <p class="text-xl text-gray-200 max-w-2xl">
            Jelajahi seluruh proyek investasi strategis yang sedang berjalan di berbagai sektor dan wilayah Indonesia
          </p>
        </div>
      </div>
    </section>

    <div class="container-custom py-12">
      <!-- Advanced Filters -->
      <div class="bg-white rounded-2xl shadow-lg p-8 mb-8 -mt-16 relative z-20" data-aos="fade-up">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
          <div class="relative">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
            <input
              v-model="filters.search"
              type="text"
              placeholder="Cari proyek..."
              class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all"
            />
          </div>
          <select
            v-model="filters.status"
            class="px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all appearance-none bg-white"
          >
            <option value="">Semua Status</option>
            <option value="planning">Perencanaan</option>
            <option value="active">Aktif</option>
            <option value="completed">Selesai</option>
            <option value="suspended">Ditangguhkan</option>
          </select>
          <select
            v-model="filters.sort_by"
            class="px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all appearance-none bg-white"
          >
            <option value="created_at">Terbaru</option>
            <option value="investment_value">Nilai Investasi</option>
            <option value="progress_percentage">Progres</option>
          </select>
          <button
            @click="loadProjects"
            class="bg-gradient-to-r from-primary-900 to-primary-700 text-white px-6 py-3 rounded-xl hover:shadow-lg transition-all transform hover:scale-105 font-semibold"
          >
            Terapkan Filter
          </button>
        </div>
      </div>

      <!-- Stats Summary -->
      <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8" data-aos="fade-up" data-aos-delay="100">
        <div class="bg-white p-6 rounded-xl shadow-md hover:shadow-lg transition-all">
          <div class="text-3xl font-bold text-primary-700 mb-1">{{ projectStore.total || 0 }}</div>
          <div class="text-sm text-gray-600">Total Proyek</div>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-md hover:shadow-lg transition-all">
          <div class="text-3xl font-bold text-green-600 mb-1">{{ countByStatus('active') }}</div>
          <div class="text-sm text-gray-600">Sedang Berjalan</div>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-md hover:shadow-lg transition-all">
          <div class="text-3xl font-bold text-blue-600 mb-1">{{ countByStatus('completed') }}</div>
          <div class="text-sm text-gray-600">Selesai</div>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-md hover:shadow-lg transition-all">
          <div class="text-3xl font-bold text-gold-600 mb-1">{{ formatShortCurrency(totalInvestment) }}</div>
          <div class="text-sm text-gray-600">Total Investasi</div>
        </div>
      </div>

      <!-- Projects Grid -->
      <div v-if="!projectStore.loading && projectStore.projects.length > 0">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
          <router-link
            v-for="(project, index) in projectStore.projects"
            :key="project.id"
            :to="`/proyek/${project.slug}`"
            class="group bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2"
            data-aos="fade-up"
            :data-aos-delay="(index % 3) * 100"
          >
            <div class="relative overflow-hidden h-56 bg-gradient-to-br from-gray-200 to-gray-300">
              <img
                v-if="project.featured_image"
                :src="project.featured_image"
                :alt="project.title"
                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
              />
              <div v-else class="w-full h-full flex items-center justify-center">
                <svg class="w-24 h-24 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
              </div>
              <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/20 to-transparent"></div>
              <div class="absolute top-4 right-4">
                <span :class="getStatusBadgeClass(project.status)" class="px-3 py-1 rounded-full text-xs font-semibold backdrop-blur-sm">
                  {{ getStatusLabel(project.status) }}
                </span>
              </div>
              <div class="absolute bottom-4 left-4 right-4">
                <div class="flex items-center justify-between text-white">
                  <span class="text-xs font-medium">Progress</span>
                  <span class="text-sm font-bold">{{ project.progress_percentage }}%</span>
                </div>
                <div class="w-full bg-white/30 rounded-full h-1.5 mt-2">
                  <div
                    class="bg-gold-400 h-1.5 rounded-full transition-all duration-500"
                    :style="{ width: project.progress_percentage + '%' }"
                  ></div>
                </div>
              </div>
            </div>
            
            <div class="p-6">
              <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-primary-700 transition-colors line-clamp-2">
                {{ project.title }}
              </h3>
              <p class="text-gray-600 text-sm mb-4 line-clamp-3">{{ project.description }}</p>
              
              <div class="space-y-3 pt-4 border-t border-gray-100">
                <div class="flex items-center justify-between">
                  <div>
                    <div class="text-xs text-gray-500 mb-1">Nilai Investasi</div>
                    <div class="text-lg font-bold text-primary-700">{{ formatCurrency(project.investment_value) }}</div>
                  </div>
                  <svg class="w-6 h-6 text-primary-600 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                  </svg>
                </div>
                
                <div class="flex items-center text-sm text-gray-500">
                  <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                  </svg>
                  {{ project.location_city }}
                </div>
              </div>
            </div>
          </router-link>
        </div>

        <!-- Pagination -->
        <div v-if="projectStore.pagination && projectStore.pagination.last_page > 1" 
             class="flex justify-center mt-12" data-aos="fade-up">
          <div class="flex space-x-2">
            <button
              v-for="page in projectStore.pagination.last_page"
              :key="page"
              @click="loadProjects(page)"
              :class="[
                'px-5 py-2.5 rounded-xl font-semibold transition-all',
                page === projectStore.pagination.current_page
                  ? 'bg-primary-900 text-white'
                  : 'bg-white text-gray-700 hover:bg-gray-100 hover:shadow-md'
              ]"
            >
              {{ page }}
            </button>
          </div>
        </div>
      </div>

      <!-- Loading -->
      <div v-if="projectStore.loading" class="flex flex-col justify-center items-center py-20">
        <div class="animate-spin rounded-full h-16 w-16 border-4 border-primary-200 border-t-primary-900 mb-4"></div>
        <p class="text-gray-600 font-medium">Memuat proyek...</p>
      </div>

      <!-- Empty State -->
      <div v-if="!projectStore.loading && projectStore.projects.length === 0" class="text-center py-20" data-aos="fade-up">
        <div class="max-w-md mx-auto">
          <svg class="w-24 h-24 mx-auto text-gray-300 mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
          </svg>
          <h3 class="text-2xl font-bold text-gray-900 mb-2">Tidak Ada Proyek Ditemukan</h3>
          <p class="text-gray-600 mb-6">Coba ubah filter atau kata kunci pencarian Anda</p>
          <button
            @click="filters.search = ''; filters.status = ''; loadProjects()"
            class="inline-flex items-center bg-primary-900 text-white px-6 py-3 rounded-xl hover:bg-primary-800 transition-all"
          >
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
            </svg>
            Reset Filter
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { onMounted, reactive, computed } from 'vue';
import { useProjectStore } from '@/stores/project';
import AOS from 'aos';

const projectStore = useProjectStore();

const filters = reactive({
  search: '',
  status: '',
  sort_by: 'created_at',
  sort_order: 'desc'
});

const loadProjects = (page = 1) => {
  const params = {
    ...filters,
    page,
    per_page: 12
  };
  projectStore.fetchProjects(params);
};

const countByStatus = (status) => {
  if (!projectStore.projects) return 0;
  return projectStore.projects.filter(p => p.status === status).length;
};

const totalInvestment = computed(() => {
  if (!projectStore.projects) return 0;
  return projectStore.projects.reduce((sum, p) => sum + (p.investment_value || 0), 0);
});

const formatShortCurrency = (value) => {
  if (value >= 1000000000000) return `Rp ${(value / 1000000000000).toFixed(1)}T`;
  if (value >= 1000000000) return `Rp ${(value / 1000000000).toFixed(1)}M`;
  if (value >= 1000000) return `Rp ${(value / 1000000).toFixed(1)}Jt`;
  return formatCurrency(value);
};

const formatCurrency = (value) => {
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    minimumFractionDigits: 0,
    maximumFractionDigits: 0,
  }).format(value);
};

const getStatusLabel = (status) => {
  const labels = {
    planning: 'Perencanaan',
    active: 'Aktif',
    completed: 'Selesai',
    suspended: 'Ditangguhkan'
  };
  return labels[status] || status;
};

const getStatusBadgeClass = (status) => {
  const classes = {
    planning: 'bg-yellow-500/90 text-white',
    active: 'bg-green-500/90 text-white',
    completed: 'bg-blue-500/90 text-white',
    suspended: 'bg-red-500/90 text-white'
  };
  return classes[status] || 'bg-gray-500/90 text-white';
};

const getStatusClass = (status) => {
  const classes = {
    planning: 'bg-yellow-100 text-yellow-800',
    active: 'bg-green-100 text-green-800',
    completed: 'bg-blue-100 text-blue-800',
    suspended: 'bg-red-100 text-red-800'
  };
  return classes[status] || 'bg-gray-100 text-gray-800';
};

onMounted(() => {
  AOS.init({
    duration: 800,
    once: true,
    offset: 50,
  });
  loadProjects();
});
</script>
