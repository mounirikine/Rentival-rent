<template>
  <section class="py-4">
    <div class="container-fluid">
      <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
        <div>
          <div class="text-uppercase text-muted small fw-semibold">Subscription & Billing</div>
          <h2 class="fw-bold mb-1">Manual bank transfer activation</h2>
          <p class="text-secondary mb-0">Choose your plan, review the transfer amount, and upload your receipt for manual admin confirmation.</p>
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
          <StatusBadge :value="statusValue" />
          <button class="btn btn-outline-dark btn-sm" type="button" :disabled="refreshing" @click="loadData()">
            {{ refreshing ? 'Refreshing...' : 'Refresh Status' }}
          </button>
        </div>
      </div>

      <div class="alert border-0 shadow-sm mb-4" :class="statusNotice.className">
        <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap">
          <div>
            <h5 class="fw-bold mb-1">{{ statusNotice.title }}</h5>
            <p class="mb-0">{{ statusNotice.message }}</p>
            <div v-if="subscription?.rejection_reason" class="small mt-3">
              <strong>Reason:</strong> {{ subscription.rejection_reason }}
            </div>
            <div v-if="subscription?.admin_note" class="small mt-1">
              <strong>Admin note:</strong> {{ subscription.admin_note }}
            </div>
          </div>
          <RouterLink v-if="isActive" class="btn btn-success" to="/agency">Open Dashboard</RouterLink>
        </div>
      </div>

      <div class="row g-4">
        <div class="col-xl-8">
          <div class="row g-4">
            <div v-for="plan in plans" :key="plan.id" class="col-lg-4">
              <PricingCard :plan="plan" :mode="billingCycle" :featured="plan.slug === 'pro'" />
              <div class="d-grid gap-2 mt-3">
                <button
                  class="btn"
                  :class="isCurrentSelection(plan) ? 'btn-outline-dark' : 'btn-dark'"
                  type="button"
                  :disabled="selectingPlanId === plan.id || !canChangePlan || isCurrentSelection(plan)"
                  @click="selectPlan(plan.id)"
                >
                  {{
                    selectingPlanId === plan.id
                      ? 'Selecting...'
                      : isCurrentSelection(plan)
                        ? 'Selected Plan'
                        : selectedPlan?.id === plan.id
                          ? 'Update Selection'
                          : 'Select Plan'
                  }}
                </button>
                <div v-if="isCurrentSelection(plan)" class="small text-success fw-semibold text-center">
                  Current selection
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-xl-4">
          <div class="stat-card mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <h5 class="fw-bold mb-0">Billing Cycle</h5>
              <div class="pricing-toggle">
                <button
                  class="btn btn-sm"
                  :class="billingCycle === 'monthly' ? 'btn-dark' : 'btn-outline-dark'"
                  type="button"
                  :disabled="!canChangePlan"
                  @click="billingCycle = 'monthly'"
                >
                  Monthly
                </button>
                <button
                  class="btn btn-sm"
                  :class="billingCycle === 'yearly' ? 'btn-dark' : 'btn-outline-dark'"
                  type="button"
                  :disabled="!canChangePlan"
                  @click="billingCycle = 'yearly'"
                >
                  Yearly
                </button>
              </div>
            </div>

            <div v-if="selectedPlan" class="row g-3">
              <div class="col-12">
                <div class="small text-muted text-uppercase">Selected Plan</div>
                <div class="fw-bold fs-5">{{ selectedPlan.name }}</div>
              </div>
              <div class="col-6">
                <div class="small text-muted text-uppercase">Amount to Transfer</div>
                <div class="fw-bold">{{ formattedAmount }}</div>
              </div>
              <div class="col-6">
                <div class="small text-muted text-uppercase">Cycle</div>
                <div class="fw-bold text-capitalize">{{ subscription?.billing_cycle ?? billingCycle }}</div>
              </div>
              <div class="col-12" v-if="latestPayment">
                <div class="small text-muted text-uppercase">Latest Receipt</div>
                <div class="fw-semibold">{{ latestPayment.proof_original_name ?? 'Receipt uploaded' }}</div>
                <div class="text-secondary small">Sent on {{ formatDateTime(latestPayment.created_at) }}</div>
              </div>
            </div>
            <div v-else class="text-secondary">
              Select a plan first. After that, Rentiva will show the exact amount and unlock the receipt upload area.
            </div>
          </div>

          <div class="stat-card mb-4">
            <h5 class="fw-bold mb-3">Bank Account Details</h5>
            <div class="text-secondary">
              <div><strong>Bank:</strong> {{ bankDetails.bank_name }}</div>
              <div><strong>Account:</strong> {{ bankDetails.account_name }}</div>
              <div><strong>RIB:</strong> {{ bankDetails.rib }}</div>
              <div><strong>IBAN:</strong> {{ bankDetails.iban }}</div>
              <div><strong>SWIFT:</strong> {{ bankDetails.swift }}</div>
            </div>
            <ul v-if="bankDetails.instructions?.length" class="small text-secondary ps-3 mt-3 mb-0">
              <li v-for="instruction in bankDetails.instructions" :key="instruction">{{ instruction }}</li>
            </ul>
          </div>

          <div class="stat-card">
            <h5 class="fw-bold mb-2">{{ canResubmitProof ? 'Resend Payment Receipt' : 'Upload Payment Receipt' }}</h5>
            <p class="text-secondary mb-3">
              {{ uploadCardMessage }}
            </p>

            <form v-if="canUploadProof" class="row g-3" @submit.prevent="submitProof">
              <div class="col-12">
                <label class="form-label">Receipt / Transfer Proof</label>
                <input
                  :key="fileInputKey"
                  class="form-control"
                  type="file"
                  accept=".jpg,.jpeg,.png,.pdf,.webp"
                  @change="proof.file = $event.target.files[0]"
                />
                <div class="form-text">Accepted formats: PDF, JPG, PNG, WEBP up to 8MB.</div>
              </div>
              <div class="col-12">
                <button class="btn btn-primary w-100" :disabled="uploading || !proof.file">
                  {{ uploading ? 'Sending...' : canResubmitProof ? 'Resend Receipt' : 'Send Receipt to Admin' }}
                </button>
              </div>
            </form>

            <div v-else-if="isUnderReview" class="alert alert-warning border-0 mb-0">
              Your order has already been sent. Please wait for admin confirmation before uploading another receipt.
            </div>

            <div v-else-if="isActive" class="alert alert-success border-0 mb-0">
              Your account is active. You can now access the agency dashboard.
            </div>

            <div v-else class="alert alert-secondary border-0 mb-0">
              Select a plan first to unlock the receipt upload.
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</template>

<script setup>
import { computed, onMounted, onUnmounted, reactive, ref } from 'vue';
import { RouterLink } from 'vue-router';
import api, { withLoader, withoutLoader } from '../../services/api';
import { useAuthStore } from '../../stores/auth';
import { useToastStore } from '../../stores/toast';
import StatusBadge from '../../components/dashboard/StatusBadge.vue';
import PricingCard from '../../components/site/PricingCard.vue';

const auth = useAuthStore();
const toast = useToastStore();

const billingCycle = ref('monthly');
const plans = ref([]);
const bankDetails = ref({});
const subscription = ref(null);
const uploading = ref(false);
const refreshing = ref(false);
const selectingPlanId = ref(null);
const fileInputKey = ref(0);
let pollingHandle = null;

const proof = reactive({
  file: null,
});

const statusValue = computed(() => subscription.value?.status ?? auth.subscription?.status ?? 'pending_payment');
const selectedPlan = computed(() => subscription.value?.plan ?? null);
const latestPayment = computed(() => {
  const payments = Array.isArray(subscription.value?.payments) ? [...subscription.value.payments] : [];

  return payments.sort((left, right) => new Date(right.created_at) - new Date(left.created_at))[0] ?? null;
});
const isUnderReview = computed(() => ['under_review', 'proof_submitted'].includes(statusValue.value));
const isActive = computed(() => statusValue.value === 'active');
const canResubmitProof = computed(() => statusValue.value === 'rejected');
const canChangePlan = computed(() => !subscription.value || ['pending_payment', 'rejected'].includes(statusValue.value));
const canUploadProof = computed(() => Boolean(subscription.value?.id) && ['pending_payment', 'rejected'].includes(statusValue.value));
const formattedAmount = computed(() => {
  if (!subscription.value?.price) {
    return '--';
  }

  return formatMoney(subscription.value.price);
});
const uploadCardMessage = computed(() => {
  if (!subscription.value) {
    return 'Choose a plan first. Rentiva will use the selected plan amount automatically.';
  }

  if (isUnderReview.value) {
    return 'Your receipt is already under review. Upload is locked until an admin approves or rejects the order.';
  }

  if (isActive.value) {
    return 'No new receipt is needed. Your account is already active.';
  }

  if (canResubmitProof.value) {
    return 'Your previous receipt was rejected. Upload a new receipt to send the order back to admin review.';
  }

  return 'Upload only the receipt. The plan and amount are already fixed from your selected subscription.';
});
const statusNotice = computed(() => {
  if (!subscription.value) {
    return {
      className: 'alert-secondary',
      title: 'Choose your subscription plan',
      message: 'Select a monthly or yearly plan first. Once selected, Rentiva will show the exact amount to transfer and let you upload your receipt.',
    };
  }

  if (isActive.value) {
    return {
      className: 'alert-success',
      title: 'Account approved',
      message: 'Your payment has been approved. Your account is now active and your agency dashboard is unlocked.',
    };
  }

  if (isUnderReview.value) {
    return {
      className: 'alert-warning',
      title: 'Order sent to admin',
      message: 'Your receipt has already been uploaded. Please wait for admin confirmation. You cannot upload another receipt while the order is under review.',
    };
  }

  if (canResubmitProof.value) {
    return {
      className: 'alert-danger',
      title: 'Order rejected',
      message: 'Your payment receipt was rejected. Please read the admin message below and resend a new receipt.',
    };
  }

  return {
    className: 'alert-info',
    title: 'Upload your payment receipt',
    message: 'Your plan is selected. Transfer the exact amount shown on this page, then upload the receipt to send your order for admin confirmation.',
  };
});

async function loadData(options = {}) {
  const silent = options.silent === true;

  if (!silent) {
    refreshing.value = true;
  }

  try {
    const previousStatus = subscription.value?.status ?? auth.subscription?.status ?? null;
    const requestConfig = silent
      ? withoutLoader()
      : withLoader(options.message ?? 'Loading your subscription workspace...');

    const { data } = await api.get('/agency/subscription', requestConfig);
    const payload = data.data ?? {};

    if (Array.isArray(payload.plans) && payload.plans.length) {
      plans.value = payload.plans;
    } else if (!plans.value.length) {
      await loadPlans({ silent: true });
    }

    bankDetails.value = payload.bank_details ?? {};
    subscription.value = payload.current_subscription ?? null;

    if (subscription.value?.billing_cycle) {
      billingCycle.value = subscription.value.billing_cycle;
    }

    auth.subscription = subscription.value;
    auth.agency = payload.agency ?? auth.agency;

    if (!canUploadProof.value) {
      resetProofInput();
    }

    const nextStatus = subscription.value?.status ?? null;

    if (silent && previousStatus && nextStatus && previousStatus !== nextStatus) {
      if (nextStatus === 'active') {
        toast.push('Your account has been approved. You can now open the dashboard.');
      } else if (nextStatus === 'rejected') {
        toast.push('Your order was rejected. Please resend a new receipt.', 'danger');
      }
    }

    syncPolling();
  } catch (error) {
    if (!plans.value.length) {
      await loadPlans({ silent: true });
    }

    if (!silent) {
      toast.push(error.response?.data?.message ?? 'Unable to load your subscription status right now.', 'danger');
    }
  } finally {
    refreshing.value = false;
  }
}

async function selectPlan(planId) {
  selectingPlanId.value = planId;

  try {
    const { data } = await api.post(
      '/agency/subscription/select-plan',
      {
        plan_id: planId,
        billing_cycle: billingCycle.value,
      },
      withLoader('Saving your selected plan...')
    );

    subscription.value = data.data;
    auth.subscription = data.data;
    billingCycle.value = data.data?.billing_cycle ?? billingCycle.value;
    resetProofInput();
    toast.push('Plan selected. Upload your receipt to send your order to admin.');
    syncPolling();
  } catch (error) {
    toast.push(error.response?.data?.message ?? 'Unable to select this plan.', 'danger');
  } finally {
    selectingPlanId.value = null;
  }
}

async function submitProof() {
  if (!proof.file || !subscription.value?.id) {
    toast.push('Attach a receipt file before sending your order.', 'danger');
    return;
  }

  uploading.value = true;

  try {
    const payload = new FormData();
    payload.append('proof_path', proof.file);

    await api.post(
      `/agency/subscription/${subscription.value.id}/proof`,
      payload,
      withLoader('Uploading your payment receipt...')
    );
    toast.push('Your order has been sent successfully. Please wait for admin confirmation.');
    resetProofInput();
    await loadData({ silent: true });
  } catch (error) {
    toast.push(error.response?.data?.message ?? 'Unable to upload your receipt.', 'danger');
  } finally {
    uploading.value = false;
  }
}

async function loadPlans(options = {}) {
  const silent = options.silent === true;

  try {
    const requestConfig = silent
      ? withoutLoader()
      : withLoader(options.message ?? 'Loading available plans...');

    const { data } = await api.get('/public/plans', requestConfig);

    if (Array.isArray(data.data)) {
      plans.value = data.data;
    }

    if (!bankDetails.value.bank_name) {
      bankDetails.value = data.bank_details ?? bankDetails.value;
    }
  } catch (error) {
    if (!silent) {
      toast.push(error.response?.data?.message ?? 'Unable to load subscription plans right now.', 'danger');
    }
  }
}

function resetProofInput() {
  proof.file = null;
  fileInputKey.value += 1;
}

function isCurrentSelection(plan) {
  return selectedPlan.value?.id === plan.id && subscription.value?.billing_cycle === billingCycle.value;
}

function syncPolling() {
  if (pollingHandle) {
    window.clearInterval(pollingHandle);
    pollingHandle = null;
  }

  if (!auth.isAuthenticated || auth.isSuperAdmin || isActive.value) {
    return;
  }

  pollingHandle = window.setInterval(() => {
    loadData({ silent: true });
  }, 30000);
}

function formatMoney(value) {
  const numericValue = Number(value);
  const currency = auth.agency?.currency ?? 'MAD';

  try {
    return new Intl.NumberFormat('en-US', {
      style: 'currency',
      currency,
      minimumFractionDigits: 2,
    }).format(numericValue);
  } catch (error) {
    return `${numericValue.toFixed(2)} ${currency}`;
  }
}

function formatDateTime(value) {
  if (!value) {
    return '--';
  }

  return new Date(value).toLocaleString();
}

onMounted(() => {
  loadPlans({ silent: true });
  loadData();
});

onUnmounted(() => {
  if (pollingHandle) {
    window.clearInterval(pollingHandle);
  }
});
</script>
