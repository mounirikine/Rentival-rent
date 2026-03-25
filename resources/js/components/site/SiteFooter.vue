<template>
  <footer class="site-footer">
    <div class="container py-5">
      <div class="row g-4">
        <div class="col-lg-4">
          <h5 class="fw-bold text-white">Rentiva</h5>
          <p class="text-white-50 mb-0">Premium SaaS software for modern car rental agencies that want operational clarity, team control, and steady growth.</p>
        </div>
        <div class="col-lg-2">
          <h6 class="text-uppercase text-white-50 small">Product</h6>
          <div class="d-flex flex-column gap-2">
            <RouterLink class="footer-link" to="/about">About</RouterLink>
            <RouterLink class="footer-link" to="/pricing">Pricing</RouterLink>
            <RouterLink class="footer-link" to="/support">Support</RouterLink>
          </div>
        </div>
        <div class="col-lg-3">
          <h6 class="text-uppercase text-white-50 small">Contact</h6>
          <div class="text-white-50">
            <div>hello@rentiva.com</div>
            <div>+212 600 000 000</div>
            <div>Casablanca, Morocco</div>
          </div>
        </div>
        <div class="col-lg-3">
          <h6 class="text-uppercase text-white-50 small">CTA</h6>
          <RouterLink class="btn btn-outline-light w-100" to="/register">Start Your Agency Trial</RouterLink>
        </div>
      </div>
    </div>
  </footer>
</template>

<script setup>
import { RouterLink } from 'vue-router';
</script>
