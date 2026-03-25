import { defineStore } from 'pinia';

let nextLoaderId = 1;

export const useLoaderStore = defineStore('loader', {
  state: () => ({
    stack: [],
  }),
  getters: {
    isActive: (state) => state.stack.length > 0,
    current: (state) => state.stack[state.stack.length - 1] ?? null,
    message() {
      return this.current?.message ?? 'Please wait...';
    },
    submessage() {
      return this.current?.submessage ?? 'We are completing your action.';
    },
  },
  actions: {
    start(message = 'Please wait...', submessage = 'We are completing your action.') {
      const entry = {
        id: nextLoaderId++,
        message,
        submessage,
      };

      this.stack.push(entry);

      return entry.id;
    },
    stop(id) {
      if (!id) {
        this.stack.pop();
        return;
      }

      this.stack = this.stack.filter((entry) => entry.id !== id);
    },
    clear() {
      this.stack = [];
    },
  },
});
