import { createRouter, createWebHistory } from 'vue-router';
import { useAuthStore } from '../stores/auth';
import { agencyNavigation } from '../config/navigation';
import { getModuleConfig } from '../config/modules';

import HomePage from '../views/public/HomePage.vue';
import AboutPage from '../views/public/AboutPage.vue';
import PricingPage from '../views/public/PricingPage.vue';
import ContactPage from '../views/public/ContactPage.vue';
import SupportPage from '../views/public/SupportPage.vue';
import LoginPage from '../views/auth/LoginPage.vue';
import RegisterPage from '../views/auth/RegisterPage.vue';
import ForgotPasswordPage from '../views/auth/ForgotPasswordPage.vue';
import ResetPasswordPage from '../views/auth/ResetPasswordPage.vue';
import SubscriptionPage from '../views/onboarding/SubscriptionPage.vue';
import AdminDashboardPage from '../views/admin/AdminDashboardPage.vue';
import AgencyDashboardPage from '../views/agency/AgencyDashboardPage.vue';
import CrudModulePage from '../views/dashboard/CrudModulePage.vue';
import SubscriptionReviewPage from '../views/admin/SubscriptionReviewPage.vue';
import ProfilePage from '../views/dashboard/ProfilePage.vue';

const routes = [
  { path: '/', name: 'home', component: HomePage, meta: { layout: 'public' } },
  { path: '/about', name: 'about', component: AboutPage, meta: { layout: 'public' } },
  { path: '/pricing', name: 'pricing', component: PricingPage, meta: { layout: 'public' } },
  { path: '/contact', name: 'contact', component: ContactPage, meta: { layout: 'public' } },
  { path: '/support', name: 'support', component: SupportPage, meta: { layout: 'public' } },
  { path: '/login', name: 'login', component: LoginPage, meta: { layout: 'auth', guestOnly: true } },
  { path: '/register', name: 'register', component: RegisterPage, meta: { layout: 'auth', guestOnly: true } },
  { path: '/forgot-password', name: 'forgot-password', component: ForgotPasswordPage, meta: { layout: 'auth', guestOnly: true } },
  { path: '/reset-password', name: 'reset-password', component: ResetPasswordPage, meta: { layout: 'auth', guestOnly: true } },
  { path: '/subscription', name: 'subscription', component: SubscriptionPage, meta: { layout: 'dashboard', requiresAuth: true, allowPendingSubscription: true } },
  { path: '/admin', name: 'admin-dashboard', component: AdminDashboardPage, meta: { layout: 'dashboard', requiresAuth: true, superAdmin: true } },
  { path: '/admin/subscriptions', name: 'admin-subscriptions', component: SubscriptionReviewPage, meta: { layout: 'dashboard', requiresAuth: true, superAdmin: true } },
  { path: '/admin/:module', name: 'admin-module', component: CrudModulePage, meta: { layout: 'dashboard', requiresAuth: true, superAdmin: true, scope: 'admin' } },
  { path: '/agency', name: 'agency-dashboard', component: AgencyDashboardPage, meta: { layout: 'dashboard', requiresAuth: true } },
  { path: '/agency/:module', name: 'agency-module', component: CrudModulePage, meta: { layout: 'dashboard', requiresAuth: true, scope: 'agency' } },
  { path: '/profile', name: 'profile', component: ProfilePage, meta: { layout: 'dashboard', requiresAuth: true, allowPendingSubscription: true, title: 'Profile' } },
];

const router = createRouter({
  history: createWebHistory(),
  routes,
  scrollBehavior() {
    return { top: 0 };
  },
});

function firstAccessibleAgencyRoute(auth) {
  const items = auth.hasActiveSubscription
    ? agencyNavigation
    : agencyNavigation.filter((item) => ['/subscription', '/agency/support-tickets'].includes(item.to));

  return items.find((item) => auth.hasPermission(item.permission))?.to ?? '/login';
}

router.beforeEach(async (to) => {
  const auth = useAuthStore();
  const pendingAllowedModules = ['support-tickets'];

  if (!auth.ready) {
    await auth.fetchCurrentUser();
  }

  if (to.meta.guestOnly && auth.isAuthenticated) {
    return auth.isSuperAdmin ? { name: 'admin-dashboard' } : { name: 'agency-dashboard' };
  }

  if (to.meta.requiresAuth && !auth.isAuthenticated) {
    return { name: 'login' };
  }

  if (to.meta.superAdmin && !auth.isSuperAdmin) {
    return { name: 'agency-dashboard' };
  }

  if (to.path === '/agency' && auth.isAuthenticated && !auth.isSuperAdmin && !auth.hasPermission('view dashboard')) {
    return firstAccessibleAgencyRoute(auth);
  }

  if (to.path === '/subscription' && auth.isAuthenticated && !auth.isSuperAdmin && !auth.hasPermission('manage subscriptions')) {
    return firstAccessibleAgencyRoute(auth);
  }

  if (
    to.meta.requiresAuth &&
    !to.meta.superAdmin &&
    !to.meta.allowPendingSubscription &&
    auth.isAuthenticated &&
    !auth.isSuperAdmin &&
    !auth.hasActiveSubscription &&
    !pendingAllowedModules.includes(String(to.params.module ?? ''))
  ) {
    return { name: 'subscription' };
  }

  if (to.meta.scope === 'agency' && auth.isAuthenticated && !auth.isSuperAdmin) {
    const modulePermission = getModuleConfig('agency', String(to.params.module ?? ''))?.permission;

    if (!auth.hasPermission(modulePermission)) {
      return firstAccessibleAgencyRoute(auth);
    }
  }

  return true;
});

export default router;
