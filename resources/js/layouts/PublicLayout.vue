<template>
  <div class="site-shell">
    <SiteNavbar />
    <main>
      <slot />
    </main>
    <SiteFooter />
  </div>
</template>

<script setup>
import SiteFooter from '../components/site/SiteFooter.vue';
import SiteNavbar from '../components/site/SiteNavbar.vue';
</script>
