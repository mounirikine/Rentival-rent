<template>
  <div class="stat-card h-100">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <div>
        <div class="text-uppercase small text-muted fw-semibold">{{ title }}</div>
        <div class="fw-bold">{{ subtitle }}</div>
      </div>
    </div>
    <apexchart type="line" height="260" :options="options" :series="series"></apexchart>
  </div>
</template>

<script setup>
defineProps({
  title: String,
  subtitle: String,
  options: Object,
  series: Array,
});
</script>
