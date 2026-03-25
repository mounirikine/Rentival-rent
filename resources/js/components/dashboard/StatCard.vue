<template>
  <div class="stat-card h-100">
    <div class="d-flex align-items-start justify-content-between mb-3">
      <div>
        <div class="text-uppercase small text-muted fw-semibold">{{ label }}</div>
        <div class="display-6 fw-bold">{{ value }}</div>
      </div>
      <div class="stat-icon">
        <i class="bi" :class="icon"></i>
      </div>
    </div>
    <div class="text-secondary small">{{ hint }}</div>
  </div>
</template>

<script setup>
defineProps({
  label: String,
  value: [String, Number],
  hint: String,
  icon: String,
});
</script>
