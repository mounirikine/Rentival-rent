<template>
  <div class="pricing-card h-100" :class="{ featured }">
    <div class="d-flex justify-content-between align-items-start mb-4">
      <div>
        <div class="small text-uppercase text-muted fw-semibold mb-2">{{ plan.name }}</div>
        <h3 class="fw-bold mb-1">{{ mode === 'yearly' ? `$${plan.yearly_price}` : `$${plan.monthly_price}` }}</h3>
        <div class="text-secondary">{{ mode === 'yearly' ? 'Per year' : 'Per month' }}</div>
      </div>
      <span v-if="featured" class="badge text-bg-dark rounded-pill">Popular</span>
    </div>
    <p class="text-secondary">{{ plan.description }}</p>
    <ul class="list-unstyled d-grid gap-2 mb-4">
      <li><i class="bi bi-check2 text-success me-2"></i>{{ plan.vehicle_limit }} vehicles</li>
      <li><i class="bi bi-check2 text-success me-2"></i>{{ plan.user_limit }} team users</li>
      <li><i class="bi bi-check2 text-success me-2"></i>{{ plan.branch_limit }} branches</li>
      <li><i class="bi bi-check2 text-success me-2"></i>{{ plan.storage_limit }} GB storage</li>
    </ul>
    <RouterLink class="btn btn-primary w-100" to="/register">Choose {{ plan.name }}</RouterLink>
  </div>
</template>

<script setup>
import { RouterLink } from 'vue-router';

defineProps({
  plan: { type: Object, required: true },
  mode: { type: String, default: 'monthly' },
  featured: { type: Boolean, default: false },
});
</script>
