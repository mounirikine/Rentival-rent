<template>
  <section class="py-5">
    <div class="container py-4">
      <div class="section-heading text-center">
        <span class="pill-tag mb-3">Pricing</span>
        <h1 class="display-5 fw-bold">Choose the plan that fits your agency stage.</h1>
        <p class="text-secondary">Monthly or yearly subscriptions are activated manually after bank transfer proof review.</p>
      </div>

      <div class="d-flex justify-content-center mb-4">
        <div class="pricing-toggle">
          <button class="btn" :class="mode === 'monthly' ? 'btn-dark' : 'btn-outline-dark'" @click="mode = 'monthly'">Monthly</button>
          <button class="btn" :class="mode === 'yearly' ? 'btn-dark' : 'btn-outline-dark'" @click="mode = 'yearly'">Yearly</button>
        </div>
      </div>

      <div class="row g-4">
        <div v-for="(plan, index) in plans" :key="plan.id" class="col-lg-4">
          <PricingCard :plan="plan" :mode="mode" :featured="index === 1" />
        </div>
      </div>

      <div class="feature-card mt-5">
        <h5 class="fw-bold">Manual bank transfer workflow</h5>
        <p class="text-secondary mb-0">Version 1 uses bank transfer only. After registration, the agency selects a plan, sees bank details, uploads proof, and waits for super admin activation.</p>
      </div>
    </div>
  </section>
</template>

<script setup>
import { onMounted, ref } from 'vue';
import PricingCard from '../../components/site/PricingCard.vue';
import api from '../../services/api';

const plans = ref([]);
const mode = ref('monthly');

onMounted(async () => {
  const { data } = await api.get('/public/plans');
  plans.value = Array.isArray(data.data) ? data.data : [];
});
</script>
