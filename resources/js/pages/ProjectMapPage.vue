<template>
  <div class="min-h-screen bg-gray-50">
    <!-- Hero Header -->
    <section class="relative bg-gradient-to-br from-primary-900 via-primary-800 to-primary-700 text-white py-20 overflow-hidden">
      <div class="absolute inset-0 opacity-10">
        <div class="absolute top-0 right-0 w-96 h-96 bg-gold-500 rounded-full filter blur-3xl animate-pulse"></div>
        <div class="absolute bottom-0 left-0 w-96 h-96 bg-blue-500 rounded-full filter blur-3xl animate-pulse" style="animation-delay: 1s;"></div>
      </div>
      
      <div class="container-custom relative z-10">
        <div class="max-w-3xl mx-auto text-center" data-aos="fade-up">
          <div class="inline-block mb-4 px-4 py-2 bg-gold-600/20 rounded-full backdrop-blur-sm">
            <span class="text-gold-400 font-semibold"> {{ projectStore.mapProjects?.length || 0 }} Lokasi Proyek</span>
          </div>
          <h1 class="text-5xl md:text-6xl font-display font-bold mb-6 leading-tight">
            Peta Proyek Interaktif
          </h1>
          <p class="text-xl text-gray-200 max-w-2xl mx-auto">
            Jelajahi persebaran proyek investasi strategis di seluruh Indonesia dengan peta interaktif
          </p>
        </div>
      </div>
    </section>

    <div class="container-custom py-12">
      <!-- Map Container -->
      <div class="bg-white rounded-2xl shadow-2xl overflow-hidden mb-8 -mt-16 relative z-20" data-aos="fade-up">
        <div class="p-4 bg-gradient-to-r from-primary-50 to-gold-50 border-b border-gray-200">
          <div class="flex items-center justify-between">
            <h3 class="font-bold text-lg text-gray-900">Persebaran Proyek Nasional</h3>
            <div class="flex items-center space-x-2 text-sm text-gray-600">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
              <span>Klik marker untuk detail proyek</span>
            </div>
          </div>
        </div>
        <div id="map" class="h-[600px]"></div>
      </div>

      <!-- Stats Cards -->
      <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8" data-aos="fade-up" data-aos-delay="100">
        <div class="bg-white p-6 rounded-xl shadow-md hover:shadow-lg transition-all">
          <div class="flex items-center justify-between mb-2">
            <div class="p-2 bg-yellow-100 rounded-lg">
              <div class="w-4 h-4 bg-yellow-500 rounded-full"></div>
            </div>
            <span class="text-2xl font-bold text-gray-900">{{ countByStatus('planning') }}</span>
          </div>
          <div class="text-sm text-gray-600">Perencanaan</div>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-md hover:shadow-lg transition-all">
          <div class="flex items-center justify-between mb-2">
            <div class="p-2 bg-green-100 rounded-lg">
              <div class="w-4 h-4 bg-green-500 rounded-full"></div>
            </div>
            <span class="text-2xl font-bold text-gray-900">{{ countByStatus('active') }}</span>
          </div>
          <div class="text-sm text-gray-600">Aktif</div>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-md hover:shadow-lg transition-all">
          <div class="flex items-center justify-between mb-2">
            <div class="p-2 bg-blue-100 rounded-lg">
              <div class="w-4 h-4 bg-blue-500 rounded-full"></div>
            </div>
            <span class="text-2xl font-bold text-gray-900">{{ countByStatus('completed') }}</span>
          </div>
          <div class="text-sm text-gray-600">Selesai</div>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-md hover:shadow-lg transition-all">
          <div class="flex items-center justify-between mb-2">
            <div class="p-2 bg-red-100 rounded-lg">
              <div class="w-4 h-4 bg-red-500 rounded-full"></div>
            </div>
            <span class="text-2xl font-bold text-gray-900">{{ countByStatus('suspended') }}</span>
          </div>
          <div class="text-sm text-gray-600">Ditangguhkan</div>
        </div>
      </div>

      <!-- Legend -->
      <div class="bg-gradient-to-br from-white to-gray-50 rounded-2xl shadow-lg p-8" data-aos="fade-up" data-aos-delay="200">
        <div class="flex items-center mb-6">
          <svg class="w-6 h-6 text-primary-700 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
          </svg>
          <h3 class="font-bold text-xl text-gray-900">Legenda Status Proyek</h3>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
          <div class="flex items-center space-x-3 p-4 bg-white rounded-xl border-2 border-yellow-200 hover:border-yellow-400 transition-all">
            <div class="w-6 h-6 bg-yellow-500 rounded-full shadow-lg"></div>
            <div>
              <div class="font-semibold text-gray-900">Perencanaan</div>
              <div class="text-xs text-gray-500">Tahap Awal</div>
            </div>
          </div>
          <div class="flex items-center space-x-3 p-4 bg-white rounded-xl border-2 border-green-200 hover:border-green-400 transition-all">
            <div class="w-6 h-6 bg-green-500 rounded-full shadow-lg"></div>
            <div>
              <div class="font-semibold text-gray-900">Aktif</div>
              <div class="text-xs text-gray-500">Sedang Berjalan</div>
            </div>
          </div>
          <div class="flex items-center space-x-3 p-4 bg-white rounded-xl border-2 border-blue-200 hover:border-blue-400 transition-all">
            <div class="w-6 h-6 bg-blue-500 rounded-full shadow-lg"></div>
            <div>
              <div class="font-semibold text-gray-900">Selesai</div>
              <div class="text-xs text-gray-500">Telah Rampung</div>
            </div>
          </div>
          <div class="flex items-center space-x-3 p-4 bg-white rounded-xl border-2 border-red-200 hover:border-red-400 transition-all">
            <div class="w-6 h-6 bg-red-500 rounded-full shadow-lg"></div>
            <div>
              <div class="font-semibold text-gray-900">Ditangguhkan</div>
              <div class="text-xs text-gray-500">Tidak Aktif</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { onMounted, onUnmounted, computed } from 'vue';
import { useProjectStore } from '@/stores/project';
import { useRouter } from 'vue-router';
import L from 'leaflet';
import AOS from 'aos';

const projectStore = useProjectStore();
const router = useRouter();

let map = null;
let markers = [];

const countByStatus = (status) => {
  if (!projectStore.mapProjects) return 0;
  return projectStore.mapProjects.filter(p => p.status === status).length;
};

const getMarkerColor = (status) => {
  const colors = {
    planning: '#EAB308',
    active: '#22C55E',
    completed: '#3B82F6',
    suspended: '#EF4444'
  };
  return colors[status] || '#6B7280';
};

const createMarkerIcon = (status) => {
  const color = getMarkerColor(status);
  return L.divIcon({
    className: 'custom-marker',
    html: `
      <div style="
        background-color: ${color}; 
        width: 24px; 
        height: 24px; 
        border-radius: 50%; 
        border: 3px solid white; 
        box-shadow: 0 4px 6px rgba(0,0,0,0.3);
        cursor: pointer;
        transition: transform 0.2s;
      "></div>
    `,
    iconSize: [24, 24],
    iconAnchor: [12, 12],
    popupAnchor: [0, -12]
  });
};

const formatCurrency = (value) => {
  if (!value) return 'Rp 0';
  const trillion = value / 1000000000000;
  if (trillion >= 1) return `Rp ${trillion.toFixed(1)} T`;
  const billion = value / 1000000000;
  if (billion >= 1) return `Rp ${billion.toFixed(1)} M`;
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    minimumFractionDigits: 0,
    maximumFractionDigits: 0,
  }).format(value);
};

const initMap = () => {
  // Initialize map centered on Indonesia
  map = L.map('map').setView([-2.5, 118], 5);

  // Add tile layer with better styling
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
    maxZoom: 18,
  }).addTo(map);
};

const addMarkers = (projects) => {
  // Clear existing markers
  markers.forEach(marker => marker.remove());
  markers = [];

  // Add new markers
  projects.forEach(project => {
    if (project.latitude && project.longitude) {
      const marker = L.marker(
        [parseFloat(project.latitude), parseFloat(project.longitude)],
        { icon: createMarkerIcon(project.status) }
      ).addTo(map);

      // Create custom popup
      const popupContent = `
        <div class="p-3 min-w-[250px]">
          <h3 class="font-bold text-lg text-gray-900 mb-2">${project.title}</h3>
          <div class="space-y-2 text-sm">
            <div class="flex items-center text-gray-600">
              <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
              </svg>
              ${project.location_city}, ${project.location_province}
            </div>
            <div class="flex items-center text-gray-600">
              <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
              ${formatCurrency(project.investment_value)}
            </div>
            <div class="flex items-center">
              <span class="px-2 py-1 text-xs font-semibold rounded-full" style="background-color: ${getMarkerColor(project.status)}22; color: ${getMarkerColor(project.status)}">
                ${project.status === 'planning' ? 'Perencanaan' : project.status === 'active' ? 'Aktif' : project.status === 'completed' ? 'Selesai' : 'Ditangguhkan'}
              </span>
              <span class="ml-2 text-gray-600">${project.progress_percentage}%</span>
            </div>
          </div>
          <button 
            onclick="window.location.href='/#/proyek/${project.slug}'"
            class="mt-3 w-full bg-primary-900 hover:bg-primary-800 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-colors"
          >
            Lihat Detail
          </button>
        </div>
      `;

      marker.bindPopup(popupContent, {
        maxWidth: 300,
        className: 'custom-popup'
      });

      markers.push(marker);
    }
  });
};

onMounted(async () => {
  AOS.init({
    duration: 800,
    once: true,
    offset: 50,
  });

  await projectStore.fetchMapProjects();
  
  initMap();
  
  if (projectStore.mapProjects && projectStore.mapProjects.length > 0) {
    addMarkers(projectStore.mapProjects);
  }
});

onUnmounted(() => {
  if (map) {
    map.remove();
    map = null;
  }
});
</script>

<style scoped>
#map {
  z-index: 0;
}

:deep(.leaflet-popup-content-wrapper) {
  border-radius: 12px;
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
}

:deep(.leaflet-popup-tip) {
  box-shadow: 0 3px 14px rgba(0, 0, 0, 0.15);
}

:deep(.custom-marker div) {
  transition: transform 0.2s;
}

:deep(.custom-marker:hover div) {
  transform: scale(1.2);
}
</style>
