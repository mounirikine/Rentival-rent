<template>
  <section class="container-fluid">
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
      <div>
        <div class="text-uppercase text-muted small fw-semibold">Manual Subscription Review</div>
        <h2 class="fw-bold mb-1">Approve or reject bank transfer proofs</h2>
        <p class="text-secondary mb-0">Version 1 uses manual validation. Review each uploaded proof and activate access only after verification.</p>
      </div>
    </div>

    <div class="stat-card">
      <div class="table-responsive">
        <table class="table align-middle mb-0">
          <thead>
            <tr>
              <th>Agency</th>
              <th>Plan</th>
              <th>Billing</th>
              <th>Status</th>
              <th>Price</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <tr v-if="!rows.length">
              <td colspan="6" class="text-center py-5 text-muted">No subscriptions waiting for review.</td>
            </tr>
            <tr v-for="row in rows" :key="row.id">
              <td>{{ row.agency?.name }}</td>
              <td>{{ row.plan?.name }}</td>
              <td>{{ row.billing_cycle }}</td>
              <td><StatusBadge :value="row.status" /></td>
              <td>${{ row.price }}</td>
              <td>
                <div class="d-flex gap-2">
                  <button class="btn btn-sm btn-outline-success" @click="review(row, 'active')">Approve</button>
                  <button class="btn btn-sm btn-outline-danger" @click="review(row, 'rejected')">Reject</button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </section>
</template>

<script setup>
import { onMounted, ref } from 'vue';
import api, { withLoader, withoutLoader } from '../../services/api';
import StatusBadge from '../../components/dashboard/StatusBadge.vue';
import { useToastStore } from '../../stores/toast';

const toast = useToastStore();
const rows = ref([]);

async function fetchRows(options = {}) {
  const requestConfig = options.showLoader === false
    ? withoutLoader()
    : withLoader(options.message ?? 'Loading subscription review requests...');

  const { data } = await api.get('/admin/subscriptions', requestConfig);
  rows.value = data.data.data ?? data.data ?? [];
}

async function review(row, status) {
  try {
    await api.post(
      `/admin/subscriptions/${row.id}/review`,
      {
        status,
        admin_note: status === 'active'
          ? 'Your payment has been verified. Your Rentiva account is now active.'
          : 'We could not validate this receipt. Please upload a clearer payment proof and resend your order.',
        rejection_reason: status === 'rejected'
          ? 'The uploaded receipt could not be verified by the admin team.'
          : null,
      },
      withLoader(status === 'active' ? 'Approving subscription access...' : 'Rejecting this subscription order...')
    );
    toast.push(`Subscription ${status === 'active' ? 'approved' : 'rejected'} successfully.`);
    fetchRows({ showLoader: false });
  } catch (error) {
    toast.push('Unable to update subscription review.', 'danger');
  }
}

onMounted(fetchRows);
</script>
