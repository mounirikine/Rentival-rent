<template>
  <div>
    <h2 class="fw-bold mb-2">Forgot password?</h2>
    <p class="text-secondary mb-4">We’ll send a password reset link to your email.</p>
    <form class="row g-3" @submit.prevent="submit">
      <div class="col-12">
        <label class="form-label">Email</label>
        <input v-model="email" type="email" class="form-control" required />
      </div>
      <div class="col-12">
        <button class="btn btn-primary w-100" :disabled="loading">
          {{ loading ? 'Sending...' : 'Send Reset Link' }}
        </button>
      </div>
    </form>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import api, { withLoader } from '../../services/api';
import { useToastStore } from '../../stores/toast';

const toast = useToastStore();
const loading = ref(false);
const email = ref('');

async function submit() {
  loading.value = true;
  try {
    await api.post(
      '/auth/forgot-password',
      { email: email.value },
      withLoader('Sending your password reset link...')
    );
    toast.push('Password reset link sent.');
  } catch (error) {
    toast.push('Unable to send reset link.', 'danger');
  } finally {
    loading.value = false;
  }
}
</script>
