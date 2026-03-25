<template>
  <div>
    <section class="hero-section">
      <div class="container py-5">
        <div class="row align-items-center g-5">
          <div class="col-lg-6">
            <span class="pill-tag mb-3">Premium Car Rental SaaS</span>
            <h1 class="display-4 fw-bold mb-3">One operating system for modern car rental agencies.</h1>
            <p class="lead text-secondary mb-4">
              Rentiva helps agencies manage fleet, reservations, contracts, payments, deposits, maintenance, reports, and subscription approvals from one responsive workspace.
            </p>
            <div class="d-flex flex-wrap gap-3">
              <RouterLink class="btn btn-primary btn-lg px-4" to="/register">Get Started</RouterLink>
              <RouterLink class="btn btn-outline-dark btn-lg px-4" to="/pricing">View Pricing</RouterLink>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="hero-dashboard">
              <div class="hero-metric">
                <div class="small text-uppercase text-muted">Active Contracts</div>
                <div class="display-6 fw-bold">128</div>
              </div>
              <div class="hero-chart"></div>
              <div class="row g-3">
                <div class="col-6">
                  <div class="hero-card">
                    <div class="small text-muted">Monthly Revenue</div>
                    <div class="fw-bold fs-4">$48.2k</div>
                  </div>
                </div>
                <div class="col-6">
                  <div class="hero-card">
                    <div class="small text-muted">Fleet Utilization</div>
                    <div class="fw-bold fs-4">82%</div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="py-5">
      <div class="container">
        <div class="section-heading">
          <span class="pill-tag mb-3">Feature Highlights</span>
          <h2 class="fw-bold">Built around real rental operations</h2>
          <p class="text-secondary">Every module is designed to reduce manual work, control risk, and give managers a clearer picture of performance.</p>
        </div>
        <div class="row g-4">
          <div v-for="feature in features" :key="feature.title" class="col-md-6 col-lg-4">
            <FeatureCard v-bind="feature" />
          </div>
        </div>
      </div>
    </section>

    <section class="py-5 bg-soft">
      <div class="container">
        <div class="section-heading">
          <span class="pill-tag mb-3">Modules Showcase</span>
          <h2 class="fw-bold">Everything from reservations to maintenance</h2>
        </div>
        <div class="row g-3">
          <div v-for="module in modules" :key="module" class="col-6 col-md-4 col-lg-3">
            <div class="module-pill">{{ module }}</div>
          </div>
        </div>
      </div>
    </section>

    <section class="py-5">
      <div class="container">
        <div class="section-heading d-flex align-items-end justify-content-between flex-wrap gap-3">
          <div>
            <span class="pill-tag mb-3">Pricing Preview</span>
            <h2 class="fw-bold">Transparent plans, manual activation workflow</h2>
          </div>
          <RouterLink class="btn btn-outline-dark" to="/pricing">See Full Pricing</RouterLink>
        </div>
        <div class="row g-4">
          <div v-for="(plan, index) in plans.slice(0, 3)" :key="plan.id" class="col-lg-4">
            <PricingCard :plan="plan" mode="monthly" :featured="index === 1" />
          </div>
        </div>
      </div>
    </section>

    <section class="py-5 bg-soft">
      <div class="container">
        <div class="section-heading">
          <span class="pill-tag mb-3">Testimonials</span>
          <h2 class="fw-bold">Teams trust Rentiva to stay in control</h2>
        </div>
        <div class="row g-4">
          <div v-for="testimonial in testimonials" :key="testimonial.name" class="col-lg-4">
            <div class="testimonial-card">
              <p class="mb-4">{{ testimonial.quote }}</p>
              <div class="fw-bold">{{ testimonial.name }}</div>
              <div class="text-secondary small">{{ testimonial.role }}</div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="py-5">
      <div class="container">
        <div class="section-heading">
          <span class="pill-tag mb-3">FAQ</span>
          <h2 class="fw-bold">Answers for agency owners and operations teams</h2>
        </div>
        <FaqAccordion :items="faqItems" />
      </div>
    </section>

    <section class="py-5">
      <div class="container">
        <div class="cta-banner">
          <div>
            <div class="small text-uppercase text-white-50">Ready to launch?</div>
            <h2 class="fw-bold text-white mb-0">Start your agency workspace and submit your transfer proof today.</h2>
          </div>
          <RouterLink class="btn btn-light btn-lg" to="/register">Create Agency Account</RouterLink>
        </div>
      </div>
    </section>
  </div>
</template>

<script setup>
import { onMounted, ref } from 'vue';
import { RouterLink } from 'vue-router';
import api from '../../services/api';
import FaqAccordion from '../../components/site/FaqAccordion.vue';
import FeatureCard from '../../components/site/FeatureCard.vue';
import PricingCard from '../../components/site/PricingCard.vue';

const plans = ref([]);

const features = [
  { icon: 'bi-car-front', title: 'Fleet Command', description: 'Track availability, branch allocation, document expiries, maintenance, and profitability from one place.' },
  { icon: 'bi-calendar-check', title: 'Reservation Flow', description: 'Create, edit, extend, and convert reservations into contracts with cleaner pricing summaries and fewer conflicts.' },
  { icon: 'bi-file-earmark-text', title: 'Contracts & PDFs', description: 'Generate printable contracts and receipts with structured terms, signatures, and export-ready records.' },
  { icon: 'bi-cash-stack', title: 'Payments & Deposits', description: 'Handle partial payments, customer deposits, receipts, and outstanding balances with a clear audit trail.' },
  { icon: 'bi-tools', title: 'Maintenance Planning', description: 'Keep vehicles rentable by scheduling maintenance, tracking costs, and receiving document or mileage alerts.' },
  { icon: 'bi-bar-chart', title: 'Analytics', description: 'See revenue trends, utilization, support load, and operating health across branches and vehicles.' },
];

const modules = [
  'Vehicles', 'Clients', 'Reservations', 'Contracts',
  'Payments', 'Deposits', 'Drivers', 'Expenses',
  'Maintenance', 'Documents', 'Reports', 'Support Tickets',
];

const testimonials = [
  { name: 'Lina B.', role: 'Operations Manager', quote: 'Rentiva gave us clarity across fleet, contracts, and payments without forcing us into complicated workflows.' },
  { name: 'Yassine R.', role: 'Agency Owner', quote: 'The dashboard feels like it was built by people who understand daily rental operations, not just generic admin software.' },
  { name: 'Amine T.', role: 'Fleet Supervisor', quote: 'Maintenance tracking and vehicle document alerts alone saved us hours every week.' },
];

const faqItems = [
  { question: 'How does subscription payment work in version 1?', answer: 'Agencies choose a monthly or yearly plan, receive Rentiva bank transfer details, upload the proof, and wait for manual super admin approval.' },
  { question: 'Can each agency see only its own data?', answer: 'Yes. Rentiva uses tenant isolation so agency users access only records that belong to their agency.' },
  { question: 'Does Rentiva support contracts and receipts as PDFs?', answer: 'Yes. Contracts and payment receipts can be generated and downloaded as PDFs.' },
  { question: 'Can I manage multiple branches?', answer: 'Yes. Branches, users, vehicles, and reports can all be organized per branch.' },
];

onMounted(async () => {
  const { data } = await api.get('/public/plans');
  plans.value = Array.isArray(data.data) ? data.data : [];
});
</script>
