<template>
  <div class="min-h-screen bg-gray-50">
    <div v-if="!projectStore.loading && projectStore.currentProject" class="pb-12">
      <!-- Hero Section -->
      <div class="relative h-96 bg-primary-900">
        <img
          v-if="projectStore.currentProject.featured_image"
          :src="projectStore.currentProject.featured_image"
          :alt="projectStore.currentProject.title"
          class="w-full h-full object-cover opacity-40"
        />
        <div class="absolute inset-0 flex items-center">
          <div class="container-custom text-white">
            <h1 class="text-4xl md:text-5xl font-display font-bold mb-4" data-aos="fade-up">
              {{ projectStore.currentProject.title }}
            </h1>
            <div class="flex flex-wrap gap-4 items-center" data-aos="fade-up" data-aos-delay="100">
              <span :class="getStatusClass(projectStore.currentProject.status)" 
                    class="px-4 py-2 rounded-full text-sm font-semibold">
                {{ getStatusLabel(projectStore.currentProject.status) }}
              </span>
              <span class="text-gray-200">{{ projectStore.currentProject.location_province }}</span>
            </div>
          </div>
        </div>
      </div>

      <div class="container-custom py-12">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
          <!-- Main Content -->
          <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-lg p-8 mb-8" data-aos="fade-up">
              <h2 class="text-2xl font-bold text-primary-900 mb-4">Deskripsi Proyek</h2>
              <p class="text-gray-700 leading-relaxed mb-6">{{ projectStore.currentProject.description }}</p>
              <div v-if="projectStore.currentProject.content" v-html="projectStore.currentProject.content" 
                   class="prose max-w-none"></div>
            </div>

            <!-- Gallery -->
            <div v-if="projectStore.currentProject.gallery && projectStore.currentProject.gallery.length > 0" 
                 class="bg-white rounded-lg shadow-lg p-8" data-aos="fade-up">
              <h2 class="text-2xl font-bold text-primary-900 mb-4">Galeri</h2>
              <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                <img
                  v-for="(image, index) in projectStore.currentProject.gallery"
                  :key="index"
                  :src="image"
                  :alt="`Gallery ${index + 1}`"
                  class="w-full h-48 object-cover rounded-lg hover:opacity-75 transition-opacity cursor-pointer"
                />
              </div>
            </div>
          </div>

          <!-- Sidebar -->
          <div class="lg:col-span-1">
            <!-- Investment Info -->
            <div class="bg-white rounded-lg shadow-lg p-6 mb-8" data-aos="fade-up">
              <h3 class="text-lg font-bold text-primary-900 mb-4">Informasi Investasi</h3>
              <div class="space-y-4">
                <div>
                  <div class="text-sm text-gray-600 mb-1">Nilai Investasi</div>
                  <div class="text-2xl font-bold text-gold-600">
                    {{ formatCurrency(projectStore.currentProject.investment_value) }}
                  </div>
                </div>
                <div>
                  <div class="text-sm text-gray-600 mb-1">Progres</div>
                  <div class="flex items-center space-x-2">
                    <div class="flex-1 bg-gray-200 rounded-full h-3">
                      <div
                        class="bg-gold-600 h-3 rounded-full"
                        :style="{ width: projectStore.currentProject.progress_percentage + '%' }"
                      ></div>
                    </div>
                    <span class="text-sm font-semibold">{{ projectStore.currentProject.progress_percentage }}%</span>
                  </div>
                </div>
                <div v-if="projectStore.currentProject.start_date">
                  <div class="text-sm text-gray-600 mb-1">Tanggal Mulai</div>
                  <div class="font-semibold">{{ formatDate(projectStore.currentProject.start_date) }}</div>
                </div>
                <div v-if="projectStore.currentProject.end_date">
                  <div class="text-sm text-gray-600 mb-1">Target Selesai</div>
                  <div class="font-semibold">{{ formatDate(projectStore.currentProject.end_date) }}</div>
                </div>
              </div>
            </div>

            <!-- Partners -->
            <div v-if="projectStore.currentProject.partners && projectStore.currentProject.partners.length > 0" 
                 class="bg-white rounded-lg shadow-lg p-6" data-aos="fade-up">
              <h3 class="text-lg font-bold text-primary-900 mb-4">Mitra</h3>
              <div class="space-y-3">
                <div v-for="partner in projectStore.currentProject.partners" :key="partner.id" 
                     class="flex items-center space-x-3">
                  <img v-if="partner.logo" :src="partner.logo" :alt="partner.name" 
                       class="w-12 h-12 object-contain rounded" />
                  <div>
                    <div class="font-semibold text-sm">{{ partner.name }}</div>
                    <div class="text-xs text-gray-500">{{ partner.pivot.role }}</div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Loading -->
    <div v-if="projectStore.loading" class="flex justify-center items-center py-20">
      <div class="animate-spin rounded-full h-16 w-16 border-t-2 border-b-2 border-primary-900"></div>
    </div>
  </div>
</template>

<script setup>
import { onMounted } from 'vue';
import { useRoute } from 'vue-router';
import { useProjectStore } from '@/stores/project';

const route = useRoute();
const projectStore = useProjectStore();

onMounted(() => {
  projectStore.fetchProject(route.params.slug);
});

const formatCurrency = (value) => {
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    minimumFractionDigits: 0,
    maximumFractionDigits: 0,
  }).format(value);
};

const formatDate = (date) => {
  return new Date(date).toLocaleDateString('id-ID', {
    year: 'numeric',
    month: 'long',
    day: 'numeric',
  });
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

const getStatusClass = (status) => {
  const classes = {
    planning: 'bg-yellow-100 text-yellow-800',
    active: 'bg-green-100 text-green-800',
    completed: 'bg-blue-100 text-blue-800',
    suspended: 'bg-red-100 text-red-800'
  };
  return classes[status] || 'bg-gray-100 text-gray-800';
};
</script>
