<template>
  <div>
    <h2 class="fw-bold mb-2">Reset password</h2>
    <p class="text-secondary mb-4">Enter your reset token and choose a new password.</p>
    <form class="row g-3" @submit.prevent="submit">
      <div class="col-12">
        <label class="form-label">Email</label>
        <input v-model="form.email" type="email" class="form-control" required />
      </div>
      <div class="col-12">
        <label class="form-label">Token</label>
        <input v-model="form.token" class="form-control" required />
      </div>
      <div class="col-md-6">
        <label class="form-label">Password</label>
        <input v-model="form.password" type="password" class="form-control" required />
      </div>
      <div class="col-md-6">
        <label class="form-label">Confirm Password</label>
        <input v-model="form.password_confirmation" type="password" class="form-control" required />
      </div>
      <div class="col-12">
        <button class="btn btn-primary w-100" :disabled="loading">
          {{ loading ? 'Resetting...' : 'Reset Password' }}
        </button>
      </div>
    </form>
  </div>
</template>

<script setup>
import { reactive, ref } from 'vue';
import { useRouter } from 'vue-router';
import api, { withLoader } from '../../services/api';
import { useToastStore } from '../../stores/toast';

const router = useRouter();
const toast = useToastStore();
const loading = ref(false);
const form = reactive({
  email: '',
  token: '',
  password: '',
  password_confirmation: '',
});

async function submit() {
  loading.value = true;
  try {
    await api.post('/auth/reset-password', form, withLoader('Resetting your password...'));
    toast.push('Password reset successfully.');
    router.push('/login');
  } catch (error) {
    toast.push('Unable to reset password.', 'danger');
  } finally {
    loading.value = false;
  }
}
</script>
