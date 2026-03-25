<template>
  <Transition name="loader-fade">
    <div v-if="loader.isActive" class="global-loader">
      <div class="global-loader__backdrop"></div>
      <div class="global-loader__card">
        <div class="global-loader__spinner" aria-hidden="true"></div>
        <div class="global-loader__content">
          <div class="global-loader__title">{{ loader.message }}</div>
          <div class="global-loader__text">{{ loader.submessage }}</div>
        </div>
      </div>
    </div>
  </Transition>
</template>

<script setup>
import { useLoaderStore } from '../../stores/loader';

const loader = useLoaderStore();
</script>
