<template>
  <footer class="bg-primary-950 text-white">
    <div class="container-custom py-12">
      <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
        <!-- About -->
        <div class="col-span-1 md:col-span-2">
          <div class="flex items-center space-x-3 mb-4">
            <div class="w-12 h-12 bg-gold-600 rounded-lg flex items-center justify-center font-bold text-xl">
              D
            </div>
            <div>
              <div class="text-xl font-display font-bold">Danantara Indonesia</div>
              <div class="text-sm text-gold-400">Investasi Nasional Transparan</div>
            </div>
          </div>
          <p class="text-gray-300 text-sm mb-4">
            Portal resmi informasi investasi nasional yang menampilkan data real-time,
            laporan keuangan, dan transparansi penuh untuk kepercayaan publik.
          </p>
        </div>

        <!-- Quick Links -->
        <div>
          <h3 class="font-semibold text-lg mb-4 text-gold-400">Link Cepat</h3>
          <ul class="space-y-2">
            <li>
              <router-link to="/proyek" class="text-gray-300 hover:text-gold-400 transition-colors text-sm">
                Portofolio Proyek
              </router-link>
            </li>
            <li>
              <router-link to="/peta-proyek" class="text-gray-300 hover:text-gold-400 transition-colors text-sm">
                Peta Interaktif
              </router-link>
            </li>
            <li>
              <router-link to="/berita" class="text-gray-300 hover:text-gold-400 transition-colors text-sm">
                Berita & Governance
              </router-link>
            </li>
            <li>
              <router-link to="/laporan" class="text-gray-300 hover:text-gold-400 transition-colors text-sm">
                Laporan Publik
              </router-link>
            </li>
            <li>
              <router-link to="/tentang" class="text-gray-300 hover:text-gold-400 transition-colors text-sm">
                Tentang Kami
              </router-link>
            </li>
            <li>
              <router-link to="/faq" class="text-gray-300 hover:text-gold-400 transition-colors text-sm">
                FAQ
              </router-link>
            </li>
            <li>
              <router-link to="/kontak" class="text-gray-300 hover:text-gold-400 transition-colors text-sm">
                Hubungi Kami
              </router-link>
            </li>
          </ul>
        </div>

        <!-- Contact -->
        <div>
          <h3 class="font-semibold text-lg mb-4 text-gold-400">Kontak</h3>
          <ul class="space-y-2 text-sm text-gray-300">
            <li class="flex items-start">
              <svg class="w-4 h-4 mr-2 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
              </svg>
              <a href="mailto:info@danantara.id" class="hover:text-gold-400 transition-colors">
                info@danantara.id
              </a>
            </li>
            <li class="flex items-start">
              <svg class="w-4 h-4 mr-2 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
              </svg>
              <a href="tel:+622131927000" class="hover:text-gold-400 transition-colors">
                +62 21 3192 7000
              </a>
            </li>
            <li class="flex items-start">
              <svg class="w-4 h-4 mr-2 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
              </svg>
              <span>Jakarta Pusat, Indonesia</span>
            </li>
          </ul>
        </div>
      </div>

      <div class="border-t border-primary-800 mt-8 pt-8 text-center text-sm text-gray-400">
        <p>&copy; {{ currentYear }} Danantara Indonesia. Semua hak dilindungi.</p>
      </div>
    </div>
  </footer>
</template>

<script setup>
import { computed } from 'vue';

const currentYear = computed(() => new Date().getFullYear());
</script>
