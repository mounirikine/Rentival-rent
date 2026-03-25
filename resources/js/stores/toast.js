import { defineStore } from 'pinia';

let nextId = 1;

export const useToastStore = defineStore('toast', {
  state: () => ({
    items: [],
  }),
  actions: {
    push(message, variant = 'success') {
      const toast = { id: nextId++, message, variant };
      this.items.push(toast);

      window.setTimeout(() => {
        this.items = this.items.filter((item) => item.id !== toast.id);
      }, 3500);
    },
    remove(id) {
      this.items = this.items.filter((item) => item.id !== id);
    },
  },
});
