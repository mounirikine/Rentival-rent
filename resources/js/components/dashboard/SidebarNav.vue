<template>
  <aside class="sidebar">
    <div class="sidebar-surface">
      <div class="sidebar-glow sidebar-glow-top"></div>
      <div class="sidebar-glow sidebar-glow-bottom"></div>

      <div class="sidebar-brand-shell">
        <RouterLink class="sidebar-brand-block" :to="dashboardHome">
          <div class="sidebar-brand-mark">R</div>
          <div class="sidebar-brand-copy">
            <div class="sidebar-brand-title">Rentiva</div>
            <div class="sidebar-brand-subtitle">Rental workspace</div>
          </div>
        </RouterLink>
      </div>

      <div class="sidebar-scroll">
        <div class="sidebar-section-label">Navigation</div>
        <nav class="nav flex-column gap-2">
          <RouterLink
            v-for="item in items"
            :key="item.to"
            class="sidebar-link"
            :to="item.to"
          >
            <span class="sidebar-link-icon-wrap">
              <i class="bi sidebar-link-icon" :class="item.icon"></i>
            </span>
            <span class="sidebar-link-label">{{ item.label }}</span>
          </RouterLink>
        </nav>
      </div>
    </div>
  </aside>
</template>

<script setup>
import { computed } from 'vue';
import { RouterLink } from 'vue-router';
import { useAuthStore } from '../../stores/auth';

defineProps({
  items: { type: Array, required: true },
});

const auth = useAuthStore();
const dashboardHome = computed(() => auth.isSuperAdmin ? '/admin' : '/agency');
</script>

<style scoped>
.sidebar {
  position: relative;
  min-height: 100vh;
  height: 100vh;
  overflow: hidden;
}

.sidebar-surface {
  position: relative;
  height: 100%;
  display: flex;
  flex-direction: column;
  gap: 1.25rem;
  padding: 1.25rem;
  overflow: hidden;
  background:
    radial-gradient(circle at top left, rgba(255, 255, 255, 0.2), transparent 28%),
    radial-gradient(circle at bottom right, rgba(15, 118, 110, 0.2), transparent 28%),
    linear-gradient(180deg, #0d223f 0%, #102442 58%, #0a1830 100%);
}

.sidebar-glow {
  position: absolute;
  pointer-events: none;
  border-radius: 999px;
  filter: blur(30px);
  opacity: 0.5;
}

.sidebar-glow-top {
  width: 160px;
  height: 160px;
  top: -48px;
  left: -42px;
  background: rgba(255, 255, 255, 0.18);
}

.sidebar-glow-bottom {
  width: 180px;
  height: 180px;
  bottom: -80px;
  right: -54px;
  background: rgba(15, 118, 110, 0.22);
}

.sidebar-brand-shell,
.sidebar-scroll {
  position: relative;
  z-index: 1;
}

.sidebar-brand-block {
  display: flex;
  align-items: center;
  gap: 0.9rem;
  align-items: center;
  padding: 0.2rem 0;
  text-decoration: none;
}

.sidebar-brand-mark {
  width: 48px;
  height: 48px;
  flex-shrink: 0;
  display: grid;
  place-items: center;
  border-radius: 1rem;
  background: linear-gradient(135deg, rgba(255, 255, 255, 0.18), rgba(15, 118, 110, 0.26));
  color: white;
  font-size: 1.15rem;
  font-weight: 800;
  letter-spacing: 0.08em;
  box-shadow: 0 12px 24px rgba(0, 0, 0, 0.18);
}

.sidebar-brand-copy {
  min-width: 0;
}

.sidebar-brand-title {
  color: white;
  font-size: 1.4rem;
  font-weight: 800;
  letter-spacing: -0.04em;
  line-height: 1;
}

.sidebar-brand-subtitle {
  margin-top: 0.28rem;
  color: rgba(226, 236, 248, 0.7);
  font-size: 0.78rem;
  font-weight: 500;
  letter-spacing: 0.04em;
  text-transform: uppercase;
}

.sidebar-scroll {
  flex: 1;
  min-height: 0;
  overflow-y: auto;
  padding-right: 0.3rem;
}

.sidebar-scroll::-webkit-scrollbar {
  width: 6px;
}

.sidebar-scroll::-webkit-scrollbar-track {
  background: rgba(255, 255, 255, 0.06);
  border-radius: 999px;
}

.sidebar-scroll::-webkit-scrollbar-thumb {
  background: rgba(255, 255, 255, 0.22);
  border-radius: 999px;
}

.sidebar-scroll {
  scrollbar-width: thin;
  scrollbar-color: rgba(255, 255, 255, 0.22) rgba(255, 255, 255, 0.06);
}

.sidebar-section-label {
  margin: 0 0 0.8rem;
  padding-left: 0.25rem;
  color: rgba(226, 236, 248, 0.58);
  font-size: 0.72rem;
  font-weight: 800;
  letter-spacing: 0.14em;
  text-transform: uppercase;
}

.sidebar-link {
  display: flex;
  align-items: center;
  gap: 0.85rem;
  padding: 0.68rem 0.74rem;
  border-radius: 1rem;
  color: rgba(232, 240, 249, 0.62);
  text-decoration: none;
  font-size: 0.92rem;
  font-weight: 600;
  transition: transform 0.18s ease, background-color 0.18s ease, border-color 0.18s ease, color 0.18s ease;
  border: 1px solid transparent;
}

.sidebar-link:hover,
.sidebar-link.router-link-active {
  transform: translateX(1px);
  color: white;
  background: linear-gradient(135deg, rgba(255, 255, 255, 0.13), rgba(255, 255, 255, 0.08));
  border-color: rgba(255, 255, 255, 0.08);
}

.sidebar-link.router-link-active {
  box-shadow: 0 14px 34px rgba(5, 12, 23, 0.18);
}

.sidebar-link-icon-wrap {
  width: 34px;
  height: 34px;
  border-radius: 0.85rem;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  background: rgba(255, 255, 255, 0.045);
  flex-shrink: 0;
}

.sidebar-link.router-link-active .sidebar-link-icon-wrap,
.sidebar-link:hover .sidebar-link-icon-wrap {
  background: linear-gradient(135deg, rgba(255, 255, 255, 0.18), rgba(15, 118, 110, 0.22));
}

.sidebar-link-icon {
  font-size: 1rem;
}

.sidebar-link-label {
  min-width: 0;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

@media (max-width: 1199.98px) {
  .sidebar {
    min-height: auto;
    height: auto;
  }

  .sidebar-surface {
    max-height: none;
  }

  .sidebar-scroll {
    overflow: visible;
    padding-right: 0;
  }
}
</style>
