import { defineStore } from 'pinia';
import api, { ensureCsrfCookie, withLoader, withoutLoader } from '../services/api';

export const useAuthStore = defineStore('auth', {
  state: () => ({
    user: null,
    agency: null,
    branch: null,
    subscription: null,
    roles: [],
    permissions: [],
    ready: false,
  }),
  getters: {
    isAuthenticated: (state) => Boolean(state.user),
    isSuperAdmin: (state) => state.user?.is_super_admin === true,
    hasActiveSubscription: (state) => state.subscription?.status === 'active',
    primaryRole: (state) => state.roles[0] ?? null,
    canManageAgencyProfile: (state) => (
      state.user?.is_super_admin === true ||
      state.roles.some((role) => ['Owner', 'Manager'].includes(role)) ||
      state.permissions.includes('manage settings') ||
      state.permissions.includes('manage subscriptions')
    ),
    hasPermission: (state) => (permission) => (
      state.user?.is_super_admin === true ||
      !permission ||
      state.permissions.includes(permission)
    ),
  },
  actions: {
    normalizeList(value) {
      if (Array.isArray(value)) {
        return value.map((item) => String(item));
      }

      if (value && typeof value === 'object') {
        return Object.values(value).map((item) => String(item));
      }

      return [];
    },
    setPayload(payload) {
      this.user = payload?.user ?? null;
      this.agency = payload?.agency ?? null;
      this.branch = payload?.branch ?? null;
      this.subscription = payload?.subscription ?? null;
      this.roles = this.normalizeList(payload?.roles);
      this.permissions = this.normalizeList(payload?.permissions);
      this.ready = true;
    },
    async fetchCurrentUser() {
      try {
        const { data } = await api.get('/auth/me', withoutLoader());
        this.setPayload(data.data);
      } catch (error) {
        this.setPayload(null);
      }
    },
    async login(credentials) {
      await ensureCsrfCookie();
      const { data } = await api.post('/auth/login', credentials, withLoader('Signing you in...'));
      this.setPayload(data.data);
      return data;
    },
    async register(payload) {
      await ensureCsrfCookie();
      const { data } = await api.post('/auth/register', payload, withLoader('Creating your agency account...'));
      this.setPayload(data.data);
      return data;
    },
    async logout() {
      await api.post('/auth/logout', {}, withLoader('Signing you out...'));
      this.setPayload(null);
    },
    async updateProfile(payload) {
      const { data } = await api.post('/auth/profile', payload, withLoader('Saving your profile...'));
      this.setPayload(data.data);
      return data;
    },
  },
});
