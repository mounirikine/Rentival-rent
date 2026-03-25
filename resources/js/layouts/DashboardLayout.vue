<template>
  <div class="dashboard-shell">
    <SidebarNav :items="navigationItems" />
    <div class="dashboard-content">
      <DashboardHeader />
      <main class="dashboard-main">
        <slot />
      </main>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue';
import { useRoute } from 'vue-router';
import { adminNavigation, agencyNavigation } from '../config/navigation';
import { useAuthStore } from '../stores/auth';
import DashboardHeader from '../components/dashboard/DashboardHeader.vue';
import SidebarNav from '../components/dashboard/SidebarNav.vue';

const route = useRoute();
const auth = useAuthStore();

const navigationItems = computed(() => {
  const canAccess = (item) => auth.hasPermission(item.permission);

  if (auth.isSuperAdmin || route.path.startsWith('/admin')) {
    return adminNavigation;
  }

  if (!auth.hasActiveSubscription) {
    return agencyNavigation.filter((item) => ['/subscription', '/agency/support-tickets'].includes(item.to)).filter(canAccess);
  }

  return agencyNavigation.filter(canAccess);
});
</script>
