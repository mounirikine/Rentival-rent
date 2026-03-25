<template>
  <section class="profile-shell">
    <div class="profile-hero">
      <div class="profile-hero-main">
        <div class="profile-avatar-wrap">
          <img v-if="avatarPreview" :src="avatarPreview" :alt="form.name || 'Profile'" class="profile-avatar" />
          <div v-else class="profile-avatar profile-avatar-fallback">
            {{ initials }}
          </div>
        </div>
        <div class="profile-hero-copy">
          <div class="profile-kicker">{{ auth.isSuperAdmin ? 'Admin Profile' : 'Workspace Profile' }}</div>
          <h1 class="profile-title">{{ form.name || auth.user?.name || 'Profile' }}</h1>
          <p class="profile-subtitle">
            {{ auth.primaryRole ?? (auth.isSuperAdmin ? 'Super Admin' : 'Team Member') }}
            <span v-if="auth.branch?.name">| {{ auth.branch.name }}</span>
            <span v-if="auth.agency?.name">| {{ auth.agency.name }}</span>
          </p>
          <div class="profile-role-list">
            <span v-for="role in auth.roles" :key="role" class="profile-role-pill">{{ role }}</span>
          </div>
        </div>
      </div>
      <div class="profile-hero-stats">
        <div class="profile-stat-card">
          <span>Permissions</span>
          <strong>{{ auth.permissions.length }}</strong>
        </div>
        <div v-if="auth.agency" class="profile-stat-card">
          <span>Plan</span>
          <strong>{{ auth.subscription?.plan?.name ?? 'No Plan' }}</strong>
        </div>
        <div v-if="auth.agency" class="profile-stat-card">
          <span>Status</span>
          <strong class="text-capitalize">{{ auth.subscription?.status ?? auth.agency?.status ?? 'pending' }}</strong>
        </div>
      </div>
    </div>

    <form class="row g-4" @submit.prevent="saveProfile">
      <div class="col-xl-7">
        <div class="profile-card">
          <div class="profile-card-head">
            <div>
              <div class="profile-card-eyebrow">Personal Details</div>
              <h2 class="profile-card-title">Your account information</h2>
            </div>
            <span class="profile-card-badge">Always editable</span>
          </div>

          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Full Name</label>
              <input v-model="form.name" type="text" class="form-control" required />
            </div>
            <div class="col-md-6">
              <label class="form-label">Email</label>
              <input v-model="form.email" type="email" class="form-control" required />
            </div>
            <div class="col-md-6">
              <label class="form-label">Phone</label>
              <input v-model="form.phone" type="text" class="form-control" />
            </div>
            <div class="col-md-6">
              <label class="form-label">Job Title</label>
              <input v-model="form.job_title" type="text" class="form-control" />
            </div>
            <div class="col-md-6">
              <label class="form-label">Country</label>
              <input v-model="form.country" type="text" class="form-control" />
            </div>
            <div class="col-md-6">
              <label class="form-label">City</label>
              <input v-model="form.city" type="text" class="form-control" />
            </div>
            <div class="col-12">
              <label class="form-label">Address</label>
              <input v-model="form.address" type="text" class="form-control" />
            </div>
            <div class="col-12">
              <label class="form-label">Profile Photo</label>
              <input class="form-control" type="file" accept=".jpg,.jpeg,.png,.webp,.pdf" @change="setAvatarFile" />
            </div>
          </div>
        </div>

        <div class="profile-card mt-4">
          <div class="profile-card-head">
            <div>
              <div class="profile-card-eyebrow">Security</div>
              <h2 class="profile-card-title">Change password</h2>
            </div>
            <span class="profile-card-badge">Optional</span>
          </div>

          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">New Password</label>
              <input v-model="form.password" type="password" class="form-control" autocomplete="new-password" />
            </div>
            <div class="col-md-6">
              <label class="form-label">Confirm Password</label>
              <input v-model="form.password_confirmation" type="password" class="form-control" autocomplete="new-password" />
            </div>
          </div>
        </div>
      </div>

      <div class="col-xl-5">
        <div class="profile-card h-100">
          <div class="profile-card-head">
            <div>
              <div class="profile-card-eyebrow">Agency</div>
              <h2 class="profile-card-title">Workspace details</h2>
            </div>
            <span class="profile-card-badge" :class="{ 'profile-card-badge-muted': !canEditAgency }">
              {{ canEditAgency ? 'Editable for your role' : 'View only for your role' }}
            </span>
          </div>

          <template v-if="auth.agency">
            <div class="agency-brand-card">
              <div class="agency-logo-wrap">
                <img v-if="agencyLogoPreview" :src="agencyLogoPreview" :alt="form.agency_name || auth.agency.name" class="agency-logo" />
                <div v-else class="agency-logo agency-logo-fallback">
                  {{ agencyInitials }}
                </div>
              </div>
              <div>
                <h3 class="agency-brand-title">{{ form.agency_name || auth.agency.name }}</h3>
                <p class="agency-brand-copy mb-0">
                  {{ auth.subscription?.plan?.name ?? 'No active plan' }} plan
                  <span class="mx-2">|</span>
                  {{ auth.agency.city || 'No city set' }}
                </p>
              </div>
            </div>

            <div class="agency-metric-grid">
              <div class="agency-metric-card">
                <span>Branches</span>
                <strong>{{ auth.agency.branches_count ?? 0 }}</strong>
              </div>
              <div class="agency-metric-card">
                <span>Users</span>
                <strong>{{ auth.agency.users_count ?? 0 }}</strong>
              </div>
              <div class="agency-metric-card">
                <span>Vehicles</span>
                <strong>{{ auth.agency.vehicles_count ?? 0 }}</strong>
              </div>
            </div>

            <div class="row g-3 mt-1">
              <div class="col-md-6">
                <label class="form-label">Agency Name</label>
                <input v-model="form.agency_name" type="text" class="form-control" :disabled="!canEditAgency" />
              </div>
              <div class="col-md-6">
                <label class="form-label">Agency Email</label>
                <input v-model="form.agency_email" type="email" class="form-control" :disabled="!canEditAgency" />
              </div>
              <div class="col-md-6">
                <label class="form-label">Agency Phone</label>
                <input v-model="form.agency_phone" type="text" class="form-control" :disabled="!canEditAgency" />
              </div>
              <div class="col-md-6">
                <label class="form-label">Language</label>
                <input v-model="form.agency_language" type="text" class="form-control" :disabled="!canEditAgency" />
              </div>
              <div class="col-md-6">
                <label class="form-label">Country</label>
                <input v-model="form.agency_country" type="text" class="form-control" :disabled="!canEditAgency" />
              </div>
              <div class="col-md-6">
                <label class="form-label">City</label>
                <input v-model="form.agency_city" type="text" class="form-control" :disabled="!canEditAgency" />
              </div>
              <div class="col-md-6">
                <label class="form-label">Currency</label>
                <input v-model="form.agency_currency" type="text" class="form-control" :disabled="!canEditAgency" />
              </div>
              <div class="col-md-6">
                <label class="form-label">Timezone</label>
                <input v-model="form.agency_timezone" type="text" class="form-control" :disabled="!canEditAgency" />
              </div>
              <div class="col-12">
                <label class="form-label">Address</label>
                <input v-model="form.agency_address" type="text" class="form-control" :disabled="!canEditAgency" />
              </div>
              <div class="col-12">
                <label class="form-label">Agency Logo</label>
                <input
                  class="form-control"
                  type="file"
                  accept=".jpg,.jpeg,.png,.webp"
                  :disabled="!canEditAgency"
                  @change="setAgencyLogoFile"
                />
              </div>
            </div>

            <div v-if="!canEditAgency" class="profile-lock-note">
              Agency branding and workspace details can be updated by Owner and Manager profiles only.
            </div>
          </template>

          <template v-else>
            <div class="profile-empty-state">
              <i class="bi bi-shield-lock"></i>
              <p class="mb-0">This account is not linked to an agency workspace.</p>
            </div>
          </template>
        </div>
      </div>

      <div class="col-12 d-flex justify-content-end">
        <button class="btn btn-primary profile-save-btn" type="submit" :disabled="saving">
          <i class="bi" :class="saving ? 'bi-hourglass-split' : 'bi-check2-circle'"></i>
          <span>{{ saving ? 'Saving profile...' : 'Save Profile' }}</span>
        </button>
      </div>
    </form>
  </section>
</template>

<script setup>
import { computed, onBeforeUnmount, reactive, ref, watch } from 'vue';
import { useAuthStore } from '../../stores/auth';
import { useToastStore } from '../../stores/toast';

const auth = useAuthStore();
const toast = useToastStore();
const saving = ref(false);
const avatarFile = ref(null);
const agencyLogoFile = ref(null);
const avatarPreviewOverride = ref('');
const agencyLogoPreviewOverride = ref('');

const form = reactive({
  name: '',
  email: '',
  phone: '',
  country: '',
  city: '',
  address: '',
  job_title: '',
  password: '',
  password_confirmation: '',
  agency_name: '',
  agency_email: '',
  agency_phone: '',
  agency_country: '',
  agency_city: '',
  agency_address: '',
  agency_language: '',
  agency_currency: '',
  agency_timezone: '',
});

const canEditAgency = computed(() => Boolean(auth.agency) && auth.canManageAgencyProfile);
const avatarPreview = computed(() => avatarPreviewOverride.value || resolveImage(auth.user?.avatar_path));
const agencyLogoPreview = computed(() => agencyLogoPreviewOverride.value || resolveImage(auth.agency?.logo_path));
const initials = computed(() => initialsFrom(auth.user?.name));
const agencyInitials = computed(() => initialsFrom(auth.agency?.name));

watch(
  () => [auth.user, auth.agency],
  () => {
    form.name = auth.user?.name ?? '';
    form.email = auth.user?.email ?? '';
    form.phone = auth.user?.phone ?? '';
    form.country = auth.user?.country ?? '';
    form.city = auth.user?.city ?? '';
    form.address = auth.user?.address ?? '';
    form.job_title = auth.user?.job_title ?? '';
    form.password = '';
    form.password_confirmation = '';
    form.agency_name = auth.agency?.name ?? '';
    form.agency_email = auth.agency?.email ?? '';
    form.agency_phone = auth.agency?.phone ?? '';
    form.agency_country = auth.agency?.country ?? '';
    form.agency_city = auth.agency?.city ?? '';
    form.agency_address = auth.agency?.address ?? '';
    form.agency_language = auth.agency?.language ?? '';
    form.agency_currency = auth.agency?.currency ?? '';
    form.agency_timezone = auth.agency?.timezone ?? '';
  },
  { immediate: true, deep: true }
);

onBeforeUnmount(() => {
  if (avatarPreviewOverride.value.startsWith('blob:')) {
    URL.revokeObjectURL(avatarPreviewOverride.value);
  }

  if (agencyLogoPreviewOverride.value.startsWith('blob:')) {
    URL.revokeObjectURL(agencyLogoPreviewOverride.value);
  }
});

function initialsFrom(value) {
  return String(value ?? '')
    .split(' ')
    .filter(Boolean)
    .slice(0, 2)
    .map((part) => part.charAt(0).toUpperCase())
    .join('') || 'R';
}

function resolveImage(path) {
  if (!path || typeof path !== 'string') {
    return '';
  }

  if (path.startsWith('http://') || path.startsWith('https://') || path.startsWith('/')) {
    return path;
  }

  return `/storage/${path}`;
}

function setAvatarFile(event) {
  const [file] = event.target.files ?? [];

  if (avatarPreviewOverride.value.startsWith('blob:')) {
    URL.revokeObjectURL(avatarPreviewOverride.value);
  }

  avatarFile.value = file ?? null;
  avatarPreviewOverride.value = file ? URL.createObjectURL(file) : '';
}

function setAgencyLogoFile(event) {
  const [file] = event.target.files ?? [];

  if (agencyLogoPreviewOverride.value.startsWith('blob:')) {
    URL.revokeObjectURL(agencyLogoPreviewOverride.value);
  }

  agencyLogoFile.value = file ?? null;
  agencyLogoPreviewOverride.value = file ? URL.createObjectURL(file) : '';
}

async function saveProfile() {
  saving.value = true;

  try {
    const payload = new FormData();

    payload.append('name', form.name);
    payload.append('email', form.email);
    payload.append('phone', form.phone || '');
    payload.append('country', form.country || '');
    payload.append('city', form.city || '');
    payload.append('address', form.address || '');
    payload.append('job_title', form.job_title || '');

    if (form.password) {
      payload.append('password', form.password);
      payload.append('password_confirmation', form.password_confirmation || '');
    }

    if (avatarFile.value) {
      payload.append('avatar_path', avatarFile.value);
    }

    if (canEditAgency.value) {
      payload.append('agency_name', form.agency_name || '');
      payload.append('agency_email', form.agency_email || '');
      payload.append('agency_phone', form.agency_phone || '');
      payload.append('agency_country', form.agency_country || '');
      payload.append('agency_city', form.agency_city || '');
      payload.append('agency_address', form.agency_address || '');
      payload.append('agency_language', form.agency_language || '');
      payload.append('agency_currency', form.agency_currency || '');
      payload.append('agency_timezone', form.agency_timezone || '');

      if (agencyLogoFile.value) {
        payload.append('agency_logo_path', agencyLogoFile.value);
      }
    }

    const response = await auth.updateProfile(payload);

    avatarFile.value = null;
    agencyLogoFile.value = null;
    avatarPreviewOverride.value = '';
    agencyLogoPreviewOverride.value = '';
    form.password = '';
    form.password_confirmation = '';

    toast.push(response.message ?? 'Profile updated successfully.');
  } catch (error) {
    toast.push(error.response?.data?.message ?? 'Unable to update your profile right now.', 'danger');
  } finally {
    saving.value = false;
  }
}
</script>

<style scoped>
.profile-shell {
  display: grid;
  gap: 1.5rem;
}

.profile-hero,
.profile-card {
  background: rgba(255, 255, 255, 0.9);
  border: 1px solid rgba(20, 33, 61, 0.08);
  border-radius: 1.5rem;
  box-shadow: 0 20px 60px rgba(31, 78, 121, 0.1);
}

.profile-hero {
  padding: 1.5rem;
  display: flex;
  justify-content: space-between;
  gap: 1.5rem;
  flex-wrap: wrap;
  background:
    radial-gradient(circle at top right, rgba(15, 118, 110, 0.12), transparent 28%),
    linear-gradient(135deg, rgba(255, 255, 255, 0.98), rgba(231, 240, 248, 0.9));
}

.profile-hero-main {
  display: flex;
  align-items: center;
  gap: 1rem;
}

.profile-avatar-wrap {
  flex-shrink: 0;
}

.profile-avatar,
.agency-logo {
  width: 88px;
  height: 88px;
  border-radius: 1.5rem;
  object-fit: cover;
}

.profile-avatar-fallback,
.agency-logo-fallback {
  display: grid;
  place-items: center;
  background: linear-gradient(135deg, #1f4e79, #0f766e);
  color: white;
  font-weight: 800;
  letter-spacing: 0.08em;
}

.profile-kicker,
.profile-card-eyebrow {
  font-size: 0.72rem;
  font-weight: 800;
  text-transform: uppercase;
  letter-spacing: 0.14em;
  color: #0f766e;
}

.profile-title,
.profile-card-title {
  margin: 0;
  font-weight: 800;
}

.profile-subtitle {
  margin: 0.45rem 0 0;
  color: #51627b;
}

.profile-role-list {
  display: flex;
  flex-wrap: wrap;
  gap: 0.5rem;
  margin-top: 0.9rem;
}

.profile-role-pill,
.profile-card-badge {
  display: inline-flex;
  align-items: center;
  padding: 0.4rem 0.8rem;
  border-radius: 999px;
  background: rgba(31, 78, 121, 0.1);
  color: #1f4e79;
  font-size: 0.82rem;
  font-weight: 700;
}

.profile-card-badge-muted {
  background: rgba(81, 98, 123, 0.12);
  color: #51627b;
}

.profile-hero-stats,
.agency-metric-grid {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 0.85rem;
}

.profile-stat-card,
.agency-metric-card {
  min-width: 110px;
  padding: 1rem;
  border-radius: 1.1rem;
  background: rgba(255, 255, 255, 0.86);
  border: 1px solid rgba(20, 33, 61, 0.08);
}

.profile-stat-card span,
.agency-metric-card span {
  display: block;
  color: #6b7b91;
  font-size: 0.82rem;
}

.profile-stat-card strong,
.agency-metric-card strong {
  display: block;
  margin-top: 0.35rem;
  font-size: 1.1rem;
}

.profile-card {
  padding: 1.4rem;
}

.profile-card-head {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  gap: 1rem;
  margin-bottom: 1.25rem;
}

.agency-brand-card {
  display: flex;
  align-items: center;
  gap: 1rem;
  padding: 1rem;
  border-radius: 1.25rem;
  background: linear-gradient(135deg, rgba(31, 78, 121, 0.08), rgba(15, 118, 110, 0.08));
  margin-bottom: 1rem;
}

.agency-brand-title {
  margin: 0 0 0.25rem;
  font-size: 1.1rem;
  font-weight: 800;
}

.agency-brand-copy {
  color: #51627b;
}

.profile-lock-note,
.profile-empty-state {
  margin-top: 1rem;
  padding: 1rem;
  border-radius: 1rem;
  background: rgba(20, 33, 61, 0.05);
  color: #51627b;
}

.profile-empty-state {
  display: grid;
  place-items: center;
  gap: 0.75rem;
  min-height: 220px;
  text-align: center;
}

.profile-empty-state i {
  font-size: 2rem;
  color: #1f4e79;
}

.profile-save-btn {
  display: inline-flex;
  align-items: center;
  gap: 0.55rem;
  padding-inline: 1.2rem;
}

@media (max-width: 991.98px) {
  .profile-hero-stats,
  .agency-metric-grid {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }
}

@media (max-width: 575.98px) {
  .profile-hero-main,
  .agency-brand-card {
    flex-direction: column;
    align-items: flex-start;
  }

  .profile-hero-stats,
  .agency-metric-grid {
    grid-template-columns: 1fr;
    width: 100%;
  }
}
</style>
