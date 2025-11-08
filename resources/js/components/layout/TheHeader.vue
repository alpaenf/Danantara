<template>
  <header class="bg-primary-900 text-white shadow-lg sticky top-0 z-50">
    <nav class="container-custom">
      <div class="flex items-center justify-between h-20">
        <!-- Logo -->
        <router-link to="/" class="flex items-center space-x-3">
          <div class="w-12 h-12 bg-gold-600 rounded-lg flex items-center justify-center font-bold text-xl">
            D
          </div>
          <div class="hidden md:block">
            <div class="text-xl font-display font-bold">Danantara Indonesia</div>
            <div class="text-xs text-gold-400">Investasi Nasional Transparan</div>
          </div>
        </router-link>

        <!-- Desktop Menu -->
        <div class="hidden lg:flex items-center space-x-8">
          <router-link
            v-for="item in menuItems"
            :key="item.path"
            :to="item.path"
            :class="[
              'hover:text-gold-400 transition-colors font-medium',
              $route.path === item.path ? 'text-gold-400' : 'text-white'
            ]"
          >
            {{ $t(item.label) }}
          </router-link>
          
          <LanguageSwitcher />
        </div>

        <!-- Mobile Menu Button -->
        <button
          @click="mobileMenuOpen = !mobileMenuOpen"
          class="lg:hidden p-2 rounded-lg hover:bg-primary-800"
        >
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path
              v-if="!mobileMenuOpen"
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M4 6h16M4 12h16M4 18h16"
            />
            <path
              v-else
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M6 18L18 6M6 6l12 12"
            />
          </svg>
        </button>
      </div>

      <!-- Mobile Menu -->
      <transition
        enter-active-class="transition duration-200 ease-out"
        enter-from-class="opacity-0 -translate-y-4"
        enter-to-class="opacity-100 translate-y-0"
        leave-active-class="transition duration-150 ease-in"
        leave-from-class="opacity-100 translate-y-0"
        leave-to-class="opacity-0 -translate-y-4"
      >
        <div v-if="mobileMenuOpen" class="lg:hidden pb-4">
          <router-link
            v-for="item in menuItems"
            :key="item.path"
            :to="item.path"
            @click="mobileMenuOpen = false"
            :class="[
              'block py-2 px-4 hover:bg-primary-800 rounded-lg transition-colors',
              $route.path === item.path ? 'bg-primary-800 text-gold-400' : 'text-white'
            ]"
          >
            {{ $t(item.label) }}
          </router-link>
          
          <div class="px-4 pt-4 border-t border-primary-800 mt-4">
            <LanguageSwitcher />
          </div>
        </div>
      </transition>
    </nav>
  </header>
</template>

<script setup>
import { ref } from 'vue';
import LanguageSwitcher from '../LanguageSwitcher.vue';

const mobileMenuOpen = ref(false);

const menuItems = [
  { label: 'nav.home', path: '/' },
  { label: 'nav.projects', path: '/proyek' },
  { label: 'nav.projectMap', path: '/peta-proyek' },
  { label: 'nav.news', path: '/berita' },
  { label: 'nav.reports', path: '/laporan' },
  { label: 'nav.about', path: '/tentang' },
  { label: 'nav.contact', path: '/kontak' },
];
</script>
