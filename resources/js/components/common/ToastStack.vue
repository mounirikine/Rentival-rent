<template>
  <div class="toast-stack">
    <transition-group name="toast">
      <div
        v-for="item in toast.items"
        :key="item.id"
        class="alert shadow-sm border-0"
        :class="`alert-${item.variant}`"
      >
        <div class="d-flex align-items-center justify-content-between gap-3">
          <span>{{ item.message }}</span>
          <button class="btn-close" type="button" @click="toast.remove(item.id)"></button>
        </div>
      </div>
    </transition-group>
  </div>
</template>

<script setup>
import { useToastStore } from '../../stores/toast';

const toast = useToastStore();
</script>
