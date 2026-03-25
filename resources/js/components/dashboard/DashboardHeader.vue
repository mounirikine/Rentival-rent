<template>
  <header class="dashboard-header">
    <div class="dashboard-header-main">
      <div class="dashboard-context-chip">
        <i class="bi" :class="auth.isSuperAdmin ? 'bi-shield-check' : 'bi-grid-1x2-fill'"></i>
        <span>{{ auth.isSuperAdmin ? 'Control Center' : 'Workspace' }}</span>
      </div>
      <div>
        <h1 class="dashboard-title">{{ title }}</h1>
        <p class="dashboard-subtitle mb-0">
          {{ auth.isSuperAdmin ? 'Manage the platform with precision.' : (auth.agency?.name ?? 'Manage your workspace with confidence.') }}
        </p>
      </div>
    </div>

    <div class="dashboard-header-actions">
      <RouterLink v-if="!auth.isSuperAdmin" class="header-plan-chip" to="/subscription">
        <i class="bi" :class="auth.hasActiveSubscription ? 'bi-stars' : 'bi-bank2'"></i>
        {{ auth.hasActiveSubscription ? 'Plan & Billing' : 'Complete Subscription' }}
      </RouterLink>

      <div ref="notificationRef" class="header-menu-shell">
        <button class="header-icon-btn" type="button" aria-label="Notifications" @click="toggleNotifications">
          <i class="bi bi-bell"></i>
          <span v-if="unreadCount" class="header-icon-badge">{{ unreadCount > 99 ? '99+' : unreadCount }}</span>
        </button>

        <div v-if="showNotifications" class="notification-panel">
          <div class="notification-panel-head">
            <div>
              <div class="notification-panel-title">Notifications</div>
              <p class="notification-panel-copy mb-0">{{ unreadCount }} unread</p>
            </div>
            <button class="btn btn-link btn-sm text-decoration-none" type="button" :disabled="!unreadCount" @click="markAllRead">
              Mark all read
            </button>
          </div>

          <div v-if="notifications.length" class="notification-list">
            <button
              v-for="notification in notifications"
              :key="notification.id"
              class="notification-item"
              type="button"
              :class="{ 'notification-item-unread': !notification.read_at }"
              @click="openNotification(notification)"
            >
              <div class="notification-item-icon" :class="notificationTone(notification)">
                <i class="bi" :class="notificationIcon(notification)"></i>
              </div>
              <div class="notification-item-copy">
                <div class="notification-item-title">{{ notification.data?.title ?? 'Notification' }}</div>
                <p class="notification-item-message mb-1">{{ notification.data?.message ?? 'A new update is available in your workspace.' }}</p>
                <small class="text-muted">{{ formatTimestamp(notification.created_at) }}</small>
              </div>
            </button>
          </div>

          <div v-else class="notification-empty-state">
            <i class="bi bi-bell-slash"></i>
            <p class="mb-0">You are all caught up.</p>
          </div>
        </div>
      </div>

      <RouterLink class="header-icon-btn" to="/profile" aria-label="Profile">
        <i class="bi bi-person-circle"></i>
      </RouterLink>

      <button class="header-icon-btn header-icon-btn-danger" type="button" aria-label="Logout" @click="logout">
        <i class="bi bi-box-arrow-right"></i>
      </button>
    </div>
  </header>
</template>

<script setup>
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';
import { RouterLink, useRoute, useRouter } from 'vue-router';
import api, { withoutLoader } from '../../services/api';
import { getModuleConfig } from '../../config/modules';
import { useAuthStore } from '../../stores/auth';

const auth = useAuthStore();
const route = useRoute();
const router = useRouter();
const notificationRef = ref(null);
const notifications = ref([]);
const unreadCount = ref(0);
const showNotifications = ref(false);

const title = computed(() => {
  if (route.meta.title) {
    return String(route.meta.title);
  }

  if (route.meta.scope && route.params.module) {
    return getModuleConfig(String(route.meta.scope), String(route.params.module))?.title ?? 'Dashboard';
  }

  if (route.meta.superAdmin) {
    return 'Super Admin';
  }

  if (route.path === '/subscription') {
    return 'Subscription';
  }

  return 'Agency Dashboard';
});

onMounted(async () => {
  document.addEventListener('click', handleOutsideClick);

  if (auth.isAuthenticated) {
    await fetchNotifications();
  }
});

onBeforeUnmount(() => {
  document.removeEventListener('click', handleOutsideClick);
});

async function fetchNotifications() {
  try {
    const { data } = await api.get('/notifications', withoutLoader({ params: { per_page: 6 } }));
    notifications.value = data.data?.data ?? [];
    unreadCount.value = data.unread_count ?? 0;
  } catch (error) {
    notifications.value = [];
    unreadCount.value = 0;
  }
}

function handleOutsideClick(event) {
  if (!notificationRef.value?.contains(event.target)) {
    showNotifications.value = false;
  }
}

async function toggleNotifications() {
  showNotifications.value = !showNotifications.value;

  if (showNotifications.value) {
    await fetchNotifications();
  }
}

async function markAllRead() {
  await api.post('/notifications/read-all', {}, withoutLoader());
  unreadCount.value = 0;
  notifications.value = notifications.value.map((notification) => ({
    ...notification,
    read_at: notification.read_at ?? new Date().toISOString(),
  }));
}

function notificationIcon(notification) {
  const type = notification.data?.type ?? 'info';

  if (type === 'subscription') {
    return 'bi-bank2';
  }

  if (type === 'support') {
    return 'bi-chat-left-text';
  }

  return 'bi-info-circle';
}

function notificationTone(notification) {
  const type = notification.data?.type ?? 'info';

  if (type === 'subscription') {
    return 'notification-tone-gold';
  }

  if (type === 'support') {
    return 'notification-tone-green';
  }

  return 'notification-tone-blue';
}

function formatTimestamp(value) {
  if (!value) {
    return 'Just now';
  }

  return new Date(value).toLocaleString();
}

function openNotification(notification) {
  showNotifications.value = false;

  if (notification.data?.url) {
    router.push(notification.data.url);
  }
}

async function logout() {
  await auth.logout();
  router.push('/login');
}
</script>

<style scoped>
.dashboard-header {
  padding: 1rem 1.35rem;
  border: 1px solid rgba(20, 33, 61, 0.07);
  border-radius: 0 0 1.35rem 1.35rem;
  background:
    radial-gradient(circle at top right, rgba(15, 118, 110, 0.08), transparent 24%),
    linear-gradient(180deg, rgba(255, 255, 255, 0.92), rgba(248, 251, 255, 0.88));
  backdrop-filter: blur(14px);
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 1rem;
  position: sticky;
  top: 0;
  z-index: 10;
  box-shadow: 0 12px 35px rgba(15, 23, 42, 0.05);
}

.dashboard-header-main {
  display: flex;
  align-items: center;
  gap: 0.9rem;
  min-width: 0;
}

.dashboard-context-chip {
  display: inline-flex;
  align-items: center;
  gap: 0.45rem;
  padding: 0.5rem 0.72rem;
  border-radius: 999px;
  background: rgba(31, 78, 121, 0.08);
  color: #1f4e79;
  font-size: 0.72rem;
  font-weight: 700;
  letter-spacing: 0.08em;
  text-transform: uppercase;
  white-space: nowrap;
}

.dashboard-title {
  margin: 0;
  font-size: 1.3rem;
  font-weight: 800;
  line-height: 1.05;
}

.dashboard-subtitle {
  margin-top: 0.25rem;
  color: #5f7088;
  font-size: 0.88rem;
}

.dashboard-header-actions {
  display: flex;
  align-items: center;
  gap: 0.55rem;
  flex-shrink: 0;
}

.header-plan-chip {
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  height: 40px;
  padding: 0 0.85rem;
  border-radius: 999px;
  border: 1px solid rgba(31, 78, 121, 0.12);
  background: rgba(255, 255, 255, 0.86);
  color: #1f4e79;
  text-decoration: none;
  font-size: 0.84rem;
  font-weight: 700;
  transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease;
}

.header-plan-chip:hover {
  transform: translateY(-1px);
  box-shadow: 0 10px 24px rgba(31, 78, 121, 0.1);
  border-color: rgba(31, 78, 121, 0.2);
}

.header-menu-shell {
  position: relative;
}

.header-icon-btn {
  position: relative;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 40px;
  height: 40px;
  border-radius: 999px;
  border: 1px solid rgba(20, 33, 61, 0.07);
  background: rgba(255, 255, 255, 0.9);
  color: #14213d;
  text-decoration: none;
  transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease;
}

.header-icon-btn:hover {
  transform: translateY(-1px);
  box-shadow: 0 10px 30px rgba(31, 78, 121, 0.12);
  border-color: rgba(31, 78, 121, 0.22);
}

.header-icon-btn i {
  font-size: 1rem;
}

.header-icon-btn-danger {
  color: #b42318;
}

.header-icon-badge {
  position: absolute;
  top: -4px;
  right: -4px;
  min-width: 20px;
  height: 20px;
  padding: 0 0.35rem;
  border-radius: 999px;
  background: #d97706;
  color: white;
  font-size: 0.68rem;
  font-weight: 800;
  display: grid;
  place-items: center;
  border: 2px solid #fff;
}

.notification-panel {
  position: absolute;
  top: calc(100% + 0.7rem);
  right: 0;
  width: min(360px, calc(100vw - 2rem));
  background: rgba(255, 255, 255, 0.98);
  border: 1px solid rgba(20, 33, 61, 0.08);
  border-radius: 1.25rem;
  box-shadow: 0 24px 60px rgba(15, 23, 42, 0.16);
  padding: 1rem;
  z-index: 30;
}

.notification-panel-head {
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  gap: 1rem;
  padding-bottom: 0.85rem;
  border-bottom: 1px solid rgba(20, 33, 61, 0.08);
}

.notification-panel-title {
  font-weight: 800;
}

.notification-panel-copy {
  color: #5f7088;
  font-size: 0.88rem;
}

.notification-list {
  display: grid;
  gap: 0.75rem;
  margin-top: 0.9rem;
  max-height: 360px;
  overflow-y: auto;
}

.notification-item {
  display: flex;
  gap: 0.85rem;
  width: 100%;
  border: 0;
  border-radius: 1rem;
  padding: 0.85rem;
  text-align: left;
  background: rgba(246, 248, 251, 0.85);
}

.notification-item-unread {
  background: linear-gradient(135deg, rgba(31, 78, 121, 0.1), rgba(15, 118, 110, 0.08));
}

.notification-item-icon {
  width: 40px;
  height: 40px;
  border-radius: 0.95rem;
  display: grid;
  place-items: center;
  flex-shrink: 0;
}

.notification-tone-blue {
  background: rgba(31, 78, 121, 0.12);
  color: #1f4e79;
}

.notification-tone-green {
  background: rgba(15, 118, 110, 0.12);
  color: #0f766e;
}

.notification-tone-gold {
  background: rgba(217, 119, 6, 0.12);
  color: #b45309;
}

.notification-item-title {
  font-weight: 800;
}

.notification-item-message {
  color: #52647c;
  font-size: 0.92rem;
}

.notification-empty-state {
  display: grid;
  place-items: center;
  gap: 0.65rem;
  min-height: 180px;
  color: #5f7088;
}

.notification-empty-state i {
  font-size: 2rem;
  color: #1f4e79;
}

@media (max-width: 767.98px) {
  .dashboard-header {
    padding: 0.9rem 1rem;
    border-radius: 0 0 1rem 1rem;
  }

  .dashboard-header-main {
    width: 100%;
  }

  .dashboard-header-actions {
    width: 100%;
    justify-content: flex-end;
    flex-wrap: wrap;
  }

  .dashboard-context-chip {
    display: none;
  }

  .dashboard-title {
    font-size: 1.1rem;
  }

  .dashboard-subtitle {
    font-size: 0.8rem;
  }

  .notification-panel {
    right: -0.5rem;
  }
}
</style>
