<template>
  <section class="py-5">
    <div class="container py-4">
      <div class="section-heading">
        <span class="pill-tag mb-3">Support</span>
        <h1 class="display-6 fw-bold">Help, onboarding, and subscription guidance.</h1>
        <p class="text-secondary">We make the first setup clear, especially around manual subscription activation.</p>
      </div>
      <div class="row g-4">
        <div class="col-lg-6">
          <div class="feature-card h-100">
            <h5 class="fw-bold">Activation Steps</h5>
            <ol class="text-secondary mb-0">
              <li>Register your agency account.</li>
              <li>Select a monthly or yearly plan.</li>
              <li>Review bank transfer details.</li>
              <li>Upload payment proof.</li>
              <li>Wait for super admin approval.</li>
              <li>Access the full agency workspace after activation.</li>
            </ol>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="feature-card h-100">
            <h5 class="fw-bold">Need direct help?</h5>
            <p class="text-secondary">Use the support ticket module once logged in, or contact our team before onboarding if you want help planning your setup.</p>
            <RouterLink class="btn btn-primary" to="/contact">Contact Support</RouterLink>
          </div>
        </div>
      </div>
    </div>
  </section>
</template>

<script setup>
import { RouterLink } from 'vue-router';
</script>
