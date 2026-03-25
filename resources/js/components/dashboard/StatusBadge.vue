<template>
  <span class="badge rounded-pill status-badge" :class="`status-${normalized}`">{{ text }}</span>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
  value: { type: String, default: 'pending' },
});

const normalized = computed(() => props.value.replace(/_/g, '-'));
const text = computed(() => props.value.replace(/_/g, ' '));
</script>
