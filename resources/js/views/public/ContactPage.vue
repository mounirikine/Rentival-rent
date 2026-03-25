<template>
  <section class="py-5">
    <div class="container py-4">
      <div class="row g-4">
        <div class="col-lg-5">
          <div class="section-heading">
            <span class="pill-tag mb-3">Contact</span>
            <h1 class="display-6 fw-bold">Speak with the Rentiva team.</h1>
            <p class="text-secondary">Reach out for sales, onboarding, or support help.</p>
          </div>
          <div class="feature-card mb-3">
            <div class="fw-semibold">Email</div>
            <div class="text-secondary">hello@rentiva.com</div>
          </div>
          <div class="feature-card mb-3">
            <div class="fw-semibold">Phone</div>
            <div class="text-secondary">+212 600 000 000</div>
          </div>
          <div class="feature-card">
            <div class="fw-semibold">Address</div>
            <div class="text-secondary">Casablanca Finance District, Casablanca</div>
            <div class="map-placeholder mt-3">Map Placeholder</div>
          </div>
        </div>
        <div class="col-lg-7">
          <div class="glass-panel p-4">
            <h4 class="fw-bold mb-3">Send a message</h4>
            <form class="row g-3" @submit.prevent="submit">
              <div class="col-md-6">
                <label class="form-label">Name</label>
                <input v-model="form.name" class="form-control" required />
              </div>
              <div class="col-md-6">
                <label class="form-label">Email</label>
                <input v-model="form.email" type="email" class="form-control" required />
              </div>
              <div class="col-md-6">
                <label class="form-label">Phone</label>
                <input v-model="form.phone" class="form-control" />
              </div>
              <div class="col-md-6">
                <label class="form-label">Subject</label>
                <input v-model="form.subject" class="form-control" required />
              </div>
              <div class="col-12">
                <label class="form-label">Message</label>
                <textarea v-model="form.message" rows="6" class="form-control" required></textarea>
              </div>
              <div class="col-12">
                <button class="btn btn-primary px-4" :disabled="loading">
                  {{ loading ? 'Sending...' : 'Send Message' }}
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>
</template>

<script setup>
import { reactive, ref } from 'vue';
import api, { withLoader } from '../../services/api';
import { useToastStore } from '../../stores/toast';

const toast = useToastStore();
const loading = ref(false);
const form = reactive({
  name: '',
  email: '',
  phone: '',
  subject: '',
  message: '',
});

async function submit() {
  loading.value = true;
  try {
    await api.post('/public/contact', form, withLoader('Sending your message...'));
    toast.push('Your message has been sent.');
    Object.assign(form, { name: '', email: '', phone: '', subject: '', message: '' });
  } catch (error) {
    toast.push('Unable to send your message right now.', 'danger');
  } finally {
    loading.value = false;
  }
}
</script>
