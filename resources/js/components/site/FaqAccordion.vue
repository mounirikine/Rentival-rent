<template>
  <div class="accordion faq-accordion">
    <div v-for="(item, index) in items" :key="item.question" class="accordion-item">
      <h2 class="accordion-header">
        <button
          class="accordion-button"
          :class="{ collapsed: index !== 0 }"
          type="button"
          data-bs-toggle="collapse"
          :data-bs-target="`#faq-${index}`"
        >
          {{ item.question }}
        </button>
      </h2>
      <div :id="`faq-${index}`" class="accordion-collapse collapse" :class="{ show: index === 0 }">
        <div class="accordion-body">{{ item.answer }}</div>
      </div>
    </div>
  </div>
</template>

<script setup>
defineProps({
  items: { type: Array, required: true },
});
</script>
