<template>
  <component :is="layoutComponent">
    <RouterView />
    <GlobalLoader />
    <ToastStack />
  </component>
</template>

<script setup>
import { computed } from 'vue';
import { RouterView, useRoute } from 'vue-router';
import AuthLayout from './layouts/AuthLayout.vue';
import DashboardLayout from './layouts/DashboardLayout.vue';
import PublicLayout from './layouts/PublicLayout.vue';
import GlobalLoader from './components/common/GlobalLoader.vue';
import ToastStack from './components/common/ToastStack.vue';

const route = useRoute();

const layoutComponent = computed(() => {
  const map = {
    auth: AuthLayout,
    dashboard: DashboardLayout,
    public: PublicLayout,
  };

  return map[route.meta.layout] ?? PublicLayout;
});
</script>
