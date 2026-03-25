<template>
  <div>
    <h2 class="fw-bold mb-2">Welcome back</h2>
    <p class="text-secondary mb-4">Sign in to your Rentiva workspace.</p>
    <form class="row g-3" @submit.prevent="submit">
      <div class="col-12">
        <label class="form-label">Email</label>
        <input v-model="form.email" type="email" class="form-control" required />
      </div>
      <div class="col-12">
        <label class="form-label">Password</label>
        <input v-model="form.password" type="password" class="form-control" required />
      </div>
      <div class="col-12 d-flex justify-content-between align-items-center">
        <div class="form-check">
          <input v-model="form.remember" class="form-check-input" type="checkbox" id="rememberMe" />
          <label class="form-check-label" for="rememberMe">Remember me</label>
        </div>
        <RouterLink class="small" to="/forgot-password">Forgot password?</RouterLink>
      </div>
      <div class="col-12">
        <button class="btn btn-primary w-100" :disabled="loading">
          {{ loading ? 'Signing In...' : 'Sign In' }}
        </button>
      </div>
      <div class="col-12 text-center">
        <RouterLink to="/register">Create an agency account</RouterLink>
      </div>
    </form>
  </div>
</template>

<script setup>
import { reactive, ref } from 'vue';
import { RouterLink, useRouter } from 'vue-router';
import { useAuthStore } from '../../stores/auth';
import { useToastStore } from '../../stores/toast';

const auth = useAuthStore();
const toast = useToastStore();
const router = useRouter();
const loading = ref(false);
const form = reactive({ email: '', password: '', remember: false });

async function submit() {
  loading.value = true;
  try {
    await auth.login(form);
    router.push(auth.isSuperAdmin ? '/admin' : auth.hasActiveSubscription ? '/agency' : '/subscription');
  } catch (error) {
    toast.push(error.response?.data?.message ?? 'Login failed.', 'danger');
  } finally {
    loading.value = false;
  }
}
</script>
