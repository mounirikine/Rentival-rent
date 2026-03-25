<template>
  <section class="container-fluid">
    <div class="row g-4 mb-4">
      <div class="col-md-6 col-xl-3" v-for="card in cards" :key="card.label">
        <StatCard v-bind="card" />
      </div>
    </div>

    <div class="row g-4">
      <div class="col-xl-8">
        <ChartCard
          title="SaaS Growth"
          subtitle="Active agencies and pending proofs"
          :options="chartOptions"
          :series="series"
        />
      </div>
      <div class="col-xl-4">
        <div class="stat-card h-100">
          <div class="text-uppercase text-muted small fw-semibold mb-3">Recent Signups</div>
          <div class="d-grid gap-3">
            <div v-for="agency in metrics.recent_signups ?? []" :key="agency.id" class="d-flex justify-content-between align-items-center">
              <div>
                <div class="fw-semibold">{{ agency.name }}</div>
                <div class="text-secondary small">{{ agency.city }}</div>
              </div>
              <StatusBadge :value="agency.status" />
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue';
import api, { withLoader } from '../../services/api';
import ChartCard from '../../components/dashboard/ChartCard.vue';
import StatCard from '../../components/dashboard/StatCard.vue';
import StatusBadge from '../../components/dashboard/StatusBadge.vue';

const metrics = ref({});

const cards = computed(() => [
  { label: 'Total Agencies', value: metrics.value.total_agencies ?? 0, hint: 'All registered agencies', icon: 'bi-buildings' },
  { label: 'Active Agencies', value: metrics.value.active_agencies ?? 0, hint: 'Fully approved subscriptions', icon: 'bi-check2-circle' },
  { label: 'Pending Proofs', value: metrics.value.pending_payment_proofs ?? 0, hint: 'Waiting for review', icon: 'bi-hourglass-split' },
  { label: 'Estimated MRR', value: `$${metrics.value.monthly_recurring_revenue_estimate ?? 0}`, hint: 'Monthly recurring revenue estimate', icon: 'bi-graph-up-arrow' },
]);

const chartOptions = computed(() => ({
  chart: { toolbar: { show: false } },
  stroke: { curve: 'smooth', width: 3 },
  colors: ['#1f4e79', '#d97706'],
  xaxis: { categories: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'] },
  legend: { position: 'top' },
}));

const series = computed(() => [
  { name: 'Active Agencies', data: [12, 18, 24, 32, metrics.value.active_agencies ?? 36, (metrics.value.active_agencies ?? 36) + 4] },
  { name: 'Pending Proofs', data: [3, 4, 6, 5, metrics.value.pending_payment_proofs ?? 4, (metrics.value.pending_payment_proofs ?? 4) + 1] },
]);

onMounted(async () => {
  const { data } = await api.get('/admin/dashboard', withLoader('Loading the super admin dashboard...'));
  metrics.value = data.data ?? {};
});
</script>
