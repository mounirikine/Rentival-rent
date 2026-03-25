import axios from 'axios';
import { getActivePinia } from 'pinia';
import { useLoaderStore } from '../stores/loader';

const api = axios.create({
  baseURL: '/api/v1',
  withCredentials: true,
  headers: {
    Accept: 'application/json',
  },
});

const entityLabels = {
  agencies: 'agencies',
  'admin-users': 'admin users',
  branches: 'branches',
  clients: 'clients',
  contracts: 'contracts',
  dashboard: 'dashboard',
  deposits: 'deposits',
  documents: 'documents',
  drivers: 'drivers',
  expenses: 'expenses',
  'forgot-password': 'password reset link',
  'maintenance-records': 'maintenance records',
  notifications: 'notifications',
  payments: 'payments',
  plans: 'plans',
  reservations: 'reservations',
  'reset-password': 'password reset',
  settings: 'settings',
  subscription: 'subscription',
  subscriptions: 'subscription reviews',
  'support-tickets': 'support tickets',
  users: 'users',
  vehicles: 'vehicles',
};

function getLoaderStore() {
  return getActivePinia() ? useLoaderStore() : null;
}

function formatEntity(segment) {
  return entityLabels[segment] ?? segment.replace(/-/g, ' ');
}

function resolveEntity(segments) {
  const filtered = segments.filter((segment) => !['api', 'v1', 'admin', 'agency', 'public', 'auth'].includes(segment) && !/^\d+$/.test(segment));

  if (!filtered.length) {
    return 'workspace data';
  }

  return formatEntity(filtered[filtered.length - 1]);
}

function inferLoadingMessage(config) {
  const method = (config.method ?? 'get').toLowerCase();
  const path = (config.url ?? '').split('?')[0].replace(/^\/+/, '');
  const segments = path.split('/').filter(Boolean);

  if (path === 'auth/login') {
    return 'Signing you in...';
  }

  if (path === 'auth/register') {
    return 'Creating your agency account...';
  }

  if (path === 'auth/logout') {
    return 'Signing you out...';
  }

  if (path === 'auth/forgot-password') {
    return 'Sending your password reset link...';
  }

  if (path === 'auth/reset-password') {
    return 'Resetting your password...';
  }

  if (path === 'public/contact') {
    return 'Sending your message...';
  }

  if (path === 'agency/subscription') {
    return 'Loading your subscription workspace...';
  }

  if (path === 'agency/subscription/select-plan') {
    return 'Saving your selected plan...';
  }

  if (segments.at(-1) === 'proof') {
    return 'Uploading your payment receipt...';
  }

  if (segments.at(-1) === 'review') {
    return 'Updating the subscription review...';
  }

  if (path === 'agency/dashboard') {
    return 'Loading your agency dashboard...';
  }

  if (path === 'admin/dashboard') {
    return 'Loading the super admin dashboard...';
  }

  const entity = resolveEntity(segments);

  if (method === 'get') {
    return `Loading ${entity}...`;
  }

  if (method === 'delete') {
    return `Deleting ${entity}...`;
  }

  return `Saving ${entity}...`;
}

function normalizeLoader(config) {
  if (config.loader === false) {
    return { enabled: false };
  }

  if (config.loader === true) {
    return {
      enabled: true,
      message: inferLoadingMessage(config),
      submessage: 'This will only take a moment.',
    };
  }

  if (typeof config.loader === 'object' && config.loader !== null) {
    return {
      enabled: config.loader.enabled !== false,
      message: config.loader.message ?? inferLoadingMessage(config),
      submessage: config.loader.submessage ?? 'This will only take a moment.',
    };
  }

  if (['post', 'put', 'patch', 'delete'].includes((config.method ?? 'get').toLowerCase())) {
    return {
      enabled: true,
      message: inferLoadingMessage(config),
      submessage: 'This will only take a moment.',
    };
  }

  return { enabled: false };
}

function stopLoader(config) {
  const store = getLoaderStore();
  const loaderId = config?.metadata?.loaderId;

  if (store && loaderId) {
    store.stop(loaderId);
  }
}

api.interceptors.request.use((config) => {
  const store = getLoaderStore();
  const loader = normalizeLoader(config);

  if (store && loader.enabled) {
    const loaderId = store.start(loader.message, loader.submessage);
    config.metadata = {
      ...(config.metadata ?? {}),
      loaderId,
    };
  }

  return config;
});

api.interceptors.response.use(
  (response) => {
    stopLoader(response.config);
    return response;
  },
  (error) => {
    stopLoader(error.config);
    return Promise.reject(error);
  }
);

export async function ensureCsrfCookie() {
  await axios.get('/sanctum/csrf-cookie');
}

export function withLoader(message, config = {}) {
  return {
    ...config,
    loader: {
      ...(typeof config.loader === 'object' ? config.loader : {}),
      enabled: true,
      message,
    },
  };
}

export function withoutLoader(config = {}) {
  return {
    ...config,
    loader: false,
  };
}

export default api;
