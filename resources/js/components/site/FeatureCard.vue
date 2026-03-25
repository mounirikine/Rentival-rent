<template>
  <div class="feature-card h-100">
    <div class="feature-icon">
      <i :class="icon"></i>
    </div>
    <h5 class="fw-bold mb-2">{{ title }}</h5>
    <p class="text-secondary mb-0">{{ description }}</p>
  </div>
</template>

<script setup>
defineProps({
  icon: { type: String, required: true },
  title: { type: String, required: true },
  description: { type: String, required: true },
});
</script>
