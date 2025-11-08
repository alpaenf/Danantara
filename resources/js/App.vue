<template>
  <div id="app">
    <TheSidebar>
      <router-view />
      <TheFooter />
    </TheSidebar>
  </div>
</template>

<script setup>
import TheSidebar from './components/layout/TheSidebar.vue';
import TheFooter from './components/layout/TheFooter.vue';
</script>
