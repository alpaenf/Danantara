<template>
  <div>
    <!-- Sidebar -->
    <aside
      :class="[
        'fixed top-0 left-0 h-full bg-primary-900 text-white transition-all duration-300 z-50 flex flex-col',
        isOpen ? 'w-64' : 'w-20'
      ]"
    >
      <!-- Logo -->
      <div class="flex items-center justify-center p-4 border-b border-primary-800 min-h-[72px]">
        <transition name="fade" mode="out-in">
          <router-link v-if="isOpen" to="/" class="flex items-center gap-3">
            <div class="w-11 h-11 bg-gold-600 rounded-xl flex items-center justify-center font-bold text-xl shadow-lg flex-shrink-0">
              D
            </div>
            <div class="flex-1 min-w-0">
              <div class="text-base font-display font-bold leading-tight">Danantara</div>
              <div class="text-xs text-gold-400 leading-tight">Indonesia</div>
            </div>
          </router-link>
          <div v-else class="flex items-center justify-center">
            <div class="w-11 h-11 bg-gold-600 rounded-xl flex items-center justify-center font-bold text-xl shadow-lg">
              D
            </div>
          </div>
        </transition>
      </div>

      <!-- Menu Items -->
      <nav class="flex-1 overflow-y-auto py-4 space-y-1 scrollbar-hide">
        <router-link
          v-for="item in menuItems"
          :key="item.path"
          :to="item.path"
          :class="[
            'flex items-center px-4 py-3.5 hover:bg-primary-800 transition-all group relative',
            $route.path === item.path ? 'bg-primary-800' : ''
          ]"
        >
          <!-- Active indicator -->
          <div
            v-if="$route.path === item.path"
            class="absolute left-0 top-0 bottom-0 w-1 bg-gold-400"
          ></div>
          
          <div :class="[
            'flex items-center justify-center min-w-[2rem] w-8 h-8',
            $route.path === item.path ? 'text-gold-400' : 'text-white'
          ]">
            <component :is="item.icon" class="w-6 h-6" />
          </div>
          <transition name="fade">
            <span
              v-if="isOpen"
              :class="[
                'ml-4 font-medium text-sm whitespace-nowrap',
                $route.path === item.path ? 'text-gold-400' : 'text-white'
              ]"
            >
              {{ $t(item.label) }}
            </span>
          </transition>
        </router-link>
      </nav>

      <!-- Language Switcher & Footer -->
      <div class="border-t border-primary-800 p-4 space-y-3">
        <div v-if="isOpen">
          <div class="text-xs text-gray-400 mb-2 font-medium">{{ $t('common.language') }}</div>
          <div class="flex gap-2">
            <button
              v-for="lang in languages"
              :key="lang.code"
              @click="changeLanguage(lang.code)"
              :class="[
                'flex-1 px-3 py-2.5 rounded-lg text-sm font-semibold transition-all flex items-center justify-center gap-1.5',
                currentLocale === lang.code
                  ? 'bg-gold-600 text-white shadow-md'
                  : 'bg-primary-800 text-gray-300 hover:bg-primary-700'
              ]"
            >
              <span class="text-base">{{ lang.flag }}</span>
              <span>{{ lang.code.toUpperCase() }}</span>
            </button>
          </div>
        </div>
        <div v-else class="flex flex-col gap-2">
          <button
            v-for="lang in languages"
            :key="lang.code"
            @click="changeLanguage(lang.code)"
            :class="[
              'w-full p-2.5 rounded-lg text-xl transition-all flex items-center justify-center',
              currentLocale === lang.code
                ? 'bg-gold-600 shadow-md'
                : 'bg-primary-800 hover:bg-primary-700'
            ]"
          >
            {{ lang.flag }}
          </button>
        </div>
      </div>
    </aside>

    <!-- Main Content Wrapper -->
    <div :class="['transition-all duration-300', isOpen ? 'ml-64' : 'ml-20']">
      <slot></slot>
    </div>

    <!-- Floating Toggle Button -->
    <button
      @click="toggleSidebar"
      :class="[
        'fixed top-5 z-[60] p-2 rounded-full shadow-xl transition-all duration-300 active:scale-95 border-2',
        isOpen ? 'left-[248px]' : 'left-[64px]',
        isDarkBg ? 'bg-primary-900 text-white hover:bg-primary-800 border-primary-800' : 'bg-white text-primary-900 hover:bg-gray-50 border-gray-200'
      ]"
      @mouseenter="showTooltip = true"
      @mouseleave="showTooltip = false"
    >
      <svg class="w-4 h-4 transition-transform duration-300" :class="{ 'rotate-180': !isOpen }" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
      </svg>
      
      <!-- Tooltip -->
      <transition name="fade">
        <div
          v-if="showTooltip && !isMobile"
          class="absolute left-full ml-3 top-1/2 -translate-y-1/2 px-3 py-2 bg-gray-900 text-white text-xs rounded-lg whitespace-nowrap shadow-xl font-medium"
        >
          {{ isOpen ? ($t('common.language') === 'Bahasa' ? 'Tutup Sidebar' : 'Close Sidebar') : ($t('common.language') === 'Bahasa' ? 'Buka Sidebar' : 'Open Sidebar') }}
          <div class="absolute right-full top-1/2 -translate-y-1/2 border-4 border-transparent border-r-gray-900"></div>
        </div>
      </transition>
    </button>

    <!-- Mobile Overlay -->
    <div
      v-if="isOpen && isMobile"
      class="fixed inset-0 bg-black/50 z-40 lg:hidden"
      @click="closeSidebar"
    ></div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { useI18n } from 'vue-i18n';

const { locale } = useI18n();

// Icons as inline SVG components
const HomeIcon = {
  template: `<svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>`
};

const ProjectIcon = {
  template: `<svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>`
};

const MapIcon = {
  template: `<svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>`
};

const NewsIcon = {
  template: `<svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>`
};

const ReportIcon = {
  template: `<svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>`
};

const AboutIcon = {
  template: `<svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>`
};

const ContactIcon = {
  template: `<svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>`
};

const isOpen = ref(true);
const isMobile = ref(false);
const isDarkBg = ref(false); // Default to light background
const showTooltip = ref(false);

const menuItems = [
  { label: 'nav.home', path: '/', icon: HomeIcon },
  { label: 'nav.projects', path: '/proyek', icon: ProjectIcon },
  { label: 'nav.projectMap', path: '/peta-proyek', icon: MapIcon },
  { label: 'nav.news', path: '/berita', icon: NewsIcon },
  { label: 'nav.reports', path: '/laporan', icon: ReportIcon },
  { label: 'nav.about', path: '/tentang', icon: AboutIcon },
  { label: 'nav.contact', path: '/kontak', icon: ContactIcon },
];

const languages = [
  { code: 'id', name: 'Indonesia', flag: '🇮🇩' },
  { code: 'en', name: 'English', flag: '🇬🇧' }
];

const currentLocale = computed(() => locale.value);

const toggleSidebar = () => {
  isOpen.value = !isOpen.value;
  localStorage.setItem('sidebarOpen', isOpen.value);
};

const closeSidebar = () => {
  if (isMobile.value) {
    isOpen.value = false;
  }
};

const changeLanguage = (lang) => {
  locale.value = lang;
  localStorage.setItem('locale', lang);
};

const checkMobile = () => {
  isMobile.value = window.innerWidth < 1024;
  if (isMobile.value) {
    isOpen.value = false;
  }
};

const detectBackground = () => {
  requestAnimationFrame(() => {
    const buttonLeft = isOpen.value ? 248 : 64;
    const x = buttonLeft + 24; // button center
    const y = 40; // top position + half button height
    
    // Get all elements at that point
    const elements = document.elementsFromPoint(x, y);
    
    // Find the first non-button element
    const mainElement = elements.find(el => 
      !el.classList.contains('fixed') && 
      el.tagName !== 'BUTTON' &&
      el.tagName !== 'svg' &&
      el.tagName !== 'path'
    );
    
    if (mainElement) {
      const style = window.getComputedStyle(mainElement);
      let bgColor = style.backgroundColor;
      
      // Check parent if current element has transparent bg
      if (bgColor === 'rgba(0, 0, 0, 0)' || bgColor === 'transparent') {
        let parent = mainElement.parentElement;
        while (parent && (bgColor === 'rgba(0, 0, 0, 0)' || bgColor === 'transparent')) {
          bgColor = window.getComputedStyle(parent).backgroundColor;
          parent = parent.parentElement;
        }
      }
      
      const rgb = bgColor.match(/\d+/g);
      if (rgb && rgb.length >= 3) {
        // Calculate brightness
        const brightness = (parseInt(rgb[0]) * 299 + parseInt(rgb[1]) * 587 + parseInt(rgb[2]) * 114) / 1000;
        isDarkBg.value = brightness < 180; // Threshold for dark background
      }
    }
  });
};

onMounted(() => {
  // Load sidebar state from localStorage
  const savedState = localStorage.getItem('sidebarOpen');
  if (savedState !== null) {
    isOpen.value = savedState === 'true';
  }
  
  checkMobile();
  window.addEventListener('resize', checkMobile);
  window.addEventListener('scroll', detectBackground, { passive: true });
  
  // Watch for sidebar toggle
  const observer = new MutationObserver(detectBackground);
  observer.observe(document.body, { 
    childList: true, 
    subtree: true,
    attributes: true,
    attributeFilter: ['class', 'style']
  });
  
  // Initial background check
  setTimeout(detectBackground, 200);
  setInterval(detectBackground, 500); // Periodic check
});

onUnmounted(() => {
  window.removeEventListener('resize', checkMobile);
  window.removeEventListener('scroll', detectBackground);
});
</script>

<style scoped>
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.2s ease;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}

/* Hide scrollbar but keep functionality */
.scrollbar-hide {
  -ms-overflow-style: none;  /* IE and Edge */
  scrollbar-width: none;  /* Firefox */
}

.scrollbar-hide::-webkit-scrollbar {
  display: none;  /* Chrome, Safari and Opera */
}
</style>
