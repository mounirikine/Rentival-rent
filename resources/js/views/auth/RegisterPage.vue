<template>
  <div>
    <h2 class="fw-bold mb-2">Create your agency account</h2>
    <p class="text-secondary mb-4">Register first, then choose a subscription plan and upload your bank transfer proof.</p>
    <form class="row g-3" @submit.prevent="submit">
      <div class="col-md-6">
        <label class="form-label">Agency Name</label>
        <input v-model="form.agency_name" class="form-control" required />
      </div>
      <div class="col-md-6">
        <label class="form-label">Owner / Manager Name</label>
        <input v-model="form.owner_name" class="form-control" required />
      </div>
      <div class="col-md-6">
        <label class="form-label">Email</label>
        <input v-model="form.email" type="email" class="form-control" required />
      </div>
      <div class="col-md-6">
        <label class="form-label">Phone</label>
        <input v-model="form.phone" class="form-control" />
      </div>
      <div class="col-md-4">
        <label class="form-label">Country</label>
        <input v-model="form.country" class="form-control" />
      </div>
      <div class="col-md-4">
        <label class="form-label">City</label>
        <input v-model="form.city" class="form-control" />
      </div>
      <div class="col-md-4">
        <label class="form-label">Address</label>
        <input v-model="form.address" class="form-control" />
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
          {{ loading ? 'Creating Account...' : 'Create Account' }}
        </button>
      </div>
      <div class="col-12 text-center">
        <RouterLink to="/login">Already have an account?</RouterLink>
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
const form = reactive({
  agency_name: '',
  owner_name: '',
  email: '',
  phone: '',
  country: '',
  city: '',
  address: '',
  password: '',
  password_confirmation: '',
});

async function submit() {
  loading.value = true;
  try {
    await auth.register(form);
    toast.push('Account created. Select your plan to continue.');
    router.push('/subscription');
  } catch (error) {
    toast.push(error.response?.data?.message ?? 'Registration failed.', 'danger');
  } finally {
    loading.value = false;
  }
}
</script>
