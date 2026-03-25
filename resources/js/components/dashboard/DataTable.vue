<template>
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead>
        <tr>
          <th v-for="column in columns" :key="column.key">{{ column.label }}</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <tr v-if="!rows.length">
          <td :colspan="columns.length + 1" class="text-center py-5 text-muted">
            No records found yet.
          </td>
        </tr>
        <tr v-for="row in rows" :key="row.id">
          <td v-for="column in columns" :key="column.key">
            <div v-if="column.type === 'avatar'" class="avatar-cell">
              <div class="avatar-media">
                <img
                  v-if="resolveImage(valueAt(row, column.key))"
                  :src="resolveImage(valueAt(row, column.key))"
                  :alt="String(valueAt(row, column.textKey ?? column.key) ?? 'Avatar')"
                />
                <div v-else class="avatar-fallback">
                  <i class="bi bi-person-fill"></i>
                </div>
              </div>
              <div class="avatar-copy">
                <div class="avatar-title">{{ formatValue(valueAt(row, column.textKey ?? column.key)) }}</div>
                <div v-if="column.subtitleKey" class="avatar-subtitle">{{ formatValue(valueAt(row, column.subtitleKey)) }}</div>
              </div>
            </div>
            <StatusBadge v-else-if="column.badge && valueAt(row, column.key)" :value="String(valueAt(row, column.key))" />
            <span v-else>{{ formatValue(valueAt(row, column.key)) }}</span>
          </td>
          <td>
            <div class="d-flex flex-wrap gap-2">
              <button class="btn btn-sm btn-outline-primary" type="button" @click="$emit('edit', row)">Edit</button>
              <button class="btn btn-sm btn-outline-danger" type="button" @click="$emit('delete', row)">Delete</button>
              <template v-for="action in visibleActions(row)" :key="`${action.label}-${row.id}`">
                <a
                  v-if="action.type === 'link'"
                  class="btn btn-sm"
                  :class="action.variant ?? 'btn-outline-dark'"
                  :href="action.url(row)"
                  :target="action.target ?? '_blank'"
                  rel="noopener noreferrer"
                >
                  {{ action.label }}
                </a>
                <button
                  v-else
                  class="btn btn-sm"
                  :class="action.variant ?? 'btn-outline-dark'"
                  type="button"
                  @click="$emit('action', { action, row })"
                >
                  {{ action.label }}
                </button>
              </template>
            </div>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<script setup>
import StatusBadge from './StatusBadge.vue';

const props = defineProps({
  columns: { type: Array, required: true },
  rows: { type: Array, required: true },
  actions: { type: Array, default: () => [] },
});

defineEmits(['edit', 'delete', 'action']);

function valueAt(row, key) {
  return key.split('.').reduce((carry, part) => carry?.[part], row);
}

function formatValue(value) {
  if (typeof value === 'boolean') {
    return value ? 'Yes' : 'No';
  }

  return value ?? '-';
}

function visibleActions(row) {
  return props.actions.filter((action) => action.showWhen ? action.showWhen(row) : true);
}

function resolveImage(path) {
  if (!path || typeof path !== 'string') {
    return null;
  }

  if (path.startsWith('http://') || path.startsWith('https://') || path.startsWith('/')) {
    return path;
  }

  return `/storage/${path}`;
}
</script>

<style scoped>
.avatar-cell {
  display: flex;
  align-items: center;
  gap: 0.85rem;
  min-width: 14rem;
}

.avatar-media {
  width: 2.75rem;
  height: 2.75rem;
  flex-shrink: 0;
  border-radius: 50%;
  overflow: hidden;
  background: linear-gradient(135deg, #dbeafe, #eff6ff);
  border: 1px solid rgba(148, 163, 184, 0.28);
}

.avatar-media img,
.avatar-fallback {
  width: 100%;
  height: 100%;
}

.avatar-media img {
  display: block;
  object-fit: cover;
}

.avatar-fallback {
  display: grid;
  place-items: center;
  color: #2563eb;
  font-size: 1.1rem;
}

.avatar-copy {
  min-width: 0;
}

.avatar-title {
  font-weight: 600;
  color: #0f172a;
}

.avatar-subtitle {
  color: #64748b;
  font-size: 0.86rem;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}
</style>
