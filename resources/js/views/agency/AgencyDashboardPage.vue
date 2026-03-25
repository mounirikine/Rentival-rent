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
          title="Revenue & Bookings"
          subtitle="This month"
          :options="chartOptions"
          :series="series"
        />
      </div>
      <div class="col-xl-4">
        <div class="stat-card h-100">
          <div class="text-uppercase text-muted small fw-semibold mb-3">Subscription Status</div>
          <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
              <div class="fw-semibold">{{ metrics.subscription?.plan?.name ?? auth.subscription?.plan?.name ?? 'Pending Plan' }}</div>
              <div class="text-secondary small">{{ metrics.subscription?.billing_cycle ?? auth.subscription?.billing_cycle ?? 'Manual approval flow' }}</div>
            </div>
            <StatusBadge :value="metrics.subscription?.status ?? auth.subscription?.status ?? 'pending_payment'" />
          </div>
          <RouterLink class="btn btn-outline-primary w-100" to="/subscription">Manage Subscription</RouterLink>
        </div>
      </div>
    </div>
  </section>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue';
import { RouterLink } from 'vue-router';
import api, { withLoader } from '../../services/api';
import { useAuthStore } from '../../stores/auth';
import ChartCard from '../../components/dashboard/ChartCard.vue';
import StatCard from '../../components/dashboard/StatCard.vue';
import StatusBadge from '../../components/dashboard/StatusBadge.vue';

const auth = useAuthStore();
const metrics = ref({});

const cards = computed(() => [
  { label: 'Total Vehicles', value: metrics.value.total_vehicles ?? 0, hint: 'Fleet size', icon: 'bi-car-front' },
  { label: 'Available Vehicles', value: metrics.value.available_vehicles ?? 0, hint: 'Ready to rent', icon: 'bi-check2-square' },
  { label: 'Active Contracts', value: metrics.value.active_contracts ?? 0, hint: 'Ongoing rentals', icon: 'bi-file-earmark-text' },
  { label: 'Monthly Revenue', value: `$${metrics.value.monthly_revenue ?? 0}`, hint: 'Collected this month', icon: 'bi-cash-stack' },
]);

const chartOptions = computed(() => ({
  chart: { toolbar: { show: false } },
  stroke: { curve: 'smooth', width: 3 },
  colors: ['#0f766e', '#1f4e79'],
  xaxis: { categories: ['Week 1', 'Week 2', 'Week 3', 'Week 4'] },
  legend: { position: 'top' },
}));

const series = computed(() => [
  { name: 'Revenue', data: [2200, 3100, metrics.value.monthly_revenue ? metrics.value.monthly_revenue / 2 : 4200, metrics.value.monthly_revenue ?? 5200] },
  { name: 'Bookings', data: [12, 18, metrics.value.today_reservations ?? 10, (metrics.value.today_reservations ?? 10) + 8] },
]);

onMounted(async () => {
  const { data } = await api.get('/agency/dashboard', withLoader('Loading your agency dashboard...'));
  metrics.value = data.data ?? {};
});
</script>
