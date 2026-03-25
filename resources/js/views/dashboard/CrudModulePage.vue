<template>
  <section class="container-fluid">
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
      <div>
        <div class="text-uppercase text-muted small fw-semibold">{{ scopeLabel }}</div>
        <h2 class="fw-bold mb-1">{{ config.title }}</h2>
        <p class="text-secondary mb-0">Create, search, and update records from one modular workspace.</p>
      </div>
      <button class="btn btn-primary" type="button" :disabled="createDisabled" @click="openCreateModal">
        {{ createButtonLabel }}
      </button>
    </div>

    <div v-if="usageMeta" class="branch-usage-card mb-4">
      <div class="d-flex flex-column flex-lg-row justify-content-between align-items-start align-items-lg-center gap-3">
        <div>
          <div class="text-uppercase branch-usage-eyebrow">{{ usageEyebrow }}</div>
          <h3 class="branch-usage-title mb-1">
            {{ usageMeta.plan_name ? `${usageMeta.plan_name} plan` : 'Active plan' }}
          </h3>
          <p class="branch-usage-copy mb-0">{{ usageMeta.summary }}</p>
        </div>
        <div class="branch-usage-metrics">
          <div class="branch-usage-pill">
            <span>Used</span>
            <strong>{{ usageMeta.used }}</strong>
          </div>
          <div class="branch-usage-pill">
            <span>Available</span>
            <strong>{{ usageMeta.unlimited ? 'Unlimited' : usageMeta.remaining }}</strong>
          </div>
        </div>
      </div>
      <div v-if="usageMeta.limit_reached" class="branch-limit-note mt-3">
        {{ usageMeta.limit_message }}
      </div>
    </div>

    <div class="stat-card mb-4">
      <div class="row g-3 align-items-center">
        <div class="col-lg-4">
          <input v-model="search" class="form-control" placeholder="Search records..." @keyup.enter="fetchRows" />
        </div>
        <div class="col-lg-8 text-lg-end">
          <button class="btn btn-outline-dark" type="button" @click="fetchRows">Refresh</button>
        </div>
      </div>
    </div>

    <div class="stat-card">
      <DataTable
        :columns="config.columns"
        :rows="rows"
        :actions="config.actions"
        @edit="openEditModal"
        @delete="removeRow"
        @action="handleTableAction"
      />
    </div>

    <CrudModal id="crud-modal" :title="modalTitle">
      <form class="row g-3" @submit.prevent="save">
        <div v-for="field in config.fields" :key="field.name" class="col-md-6">
          <label class="form-label">{{ field.label }}</label>
          <template v-if="field.type === 'textarea'">
            <textarea v-model="form[field.name]" rows="4" class="form-control"></textarea>
          </template>
          <template v-else-if="field.type === 'select'">
            <select v-model="form[field.name]" class="form-select" :required="field.required" @change="handleSelectChange(field)">
              <option value="">{{ field.placeholder ?? 'Select...' }}</option>
              <option
                v-for="option in resolveFieldOptions(field)"
                :key="optionValue(option, field)"
                :value="optionValue(option, field)"
              >
                {{ optionLabel(option, field) }}
              </option>
            </select>
          </template>
          <template v-else-if="field.type === 'search-select'">
            <div class="search-select">
              <input
                class="form-control"
                type="text"
                :disabled="!dependenciesSatisfied(field)"
                :required="field.required && !form[field.name]"
                :placeholder="resolveFieldPlaceholder(field)"
                :value="searchSelectState[field.name]?.query ?? ''"
                @focus="openSearchSelect(field)"
                @input="handleSearchSelectInput(field, $event)"
                @blur="closeSearchSelect(field)"
              />
              <div v-if="searchSelectState[field.name]?.open" class="search-select-menu">
                <button
                  v-for="option in filteredSearchOptions(field)"
                  :key="optionValue(option, field)"
                  class="search-select-option"
                  type="button"
                  @mousedown.prevent="selectSearchOption(field, option)"
                >
                  <span class="search-select-option-title">{{ optionLabel(option, field) }}</span>
                  <small v-if="optionDescription(option, field)" class="search-select-option-copy">{{ optionDescription(option, field) }}</small>
                </button>
                <div v-if="!filteredSearchOptions(field).length" class="search-select-empty">
                  No matching options found.
                </div>
              </div>
            </div>
          </template>
          <template v-else-if="field.type === 'checkbox'">
            <div class="form-check mt-2">
              <input v-model="form[field.name]" class="form-check-input" type="checkbox" />
              <label class="form-check-label">Enabled</label>
            </div>
          </template>
          <template v-else-if="field.type === 'file' || field.type === 'file-multiple'">
            <input class="form-control" type="file" :multiple="field.type === 'file-multiple'" @change="setFile(field, $event)" />
          </template>
          <template v-else>
            <input v-model="form[field.name]" :type="field.type ?? 'text'" class="form-control" :required="field.required" />
          </template>
        </div>
        <div class="col-12 d-flex justify-content-end gap-2">
          <button class="btn btn-outline-secondary" type="button" @click="closeModal">Cancel</button>
          <button class="btn btn-primary" type="submit" :disabled="saving">{{ saving ? 'Saving...' : 'Save Changes' }}</button>
        </div>
      </form>
    </CrudModal>

    <CrudModal v-if="isClientsModule" id="client-details-modal" title="Client Details">
      <div v-if="clientDetails" class="client-details-shell">
        <div class="client-hero">
          <div class="client-hero-media">
            <img v-if="resolveImage(clientDetails.profile_photo_path)" :src="resolveImage(clientDetails.profile_photo_path)" :alt="clientDetails.full_name" />
            <div v-else class="client-hero-fallback">
              <i class="bi bi-person-circle"></i>
            </div>
          </div>
          <div class="client-hero-copy">
            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
              <h3 class="client-hero-title mb-0">{{ clientDetails.full_name }}</h3>
              <span class="badge text-bg-light border text-capitalize">{{ clientDetails.type }}</span>
              <span v-if="clientDetails.is_blacklisted" class="badge text-bg-danger">Blacklisted</span>
            </div>
            <p class="client-hero-subtitle mb-3">
              {{ clientDetails.nationality || 'No nationality selected' }}
              <span class="mx-2">•</span>
              Trust score: {{ clientDetails.trust_score ?? 'Not set' }}
            </p>
            <div class="d-flex flex-wrap gap-2">
              <a
                v-if="clientWhatsAppUrl(clientDetails)"
                class="btn btn-success"
                :href="clientWhatsAppUrl(clientDetails)"
                target="_blank"
                rel="noopener noreferrer"
              >
                <i class="bi bi-whatsapp me-2"></i>
                WhatsApp
              </a>
              <a
                v-if="clientEmailUrl(clientDetails)"
                class="btn btn-outline-primary"
                :href="clientEmailUrl(clientDetails)"
              >
                <i class="bi bi-envelope me-2"></i>
                Email
              </a>
            </div>
          </div>
        </div>

        <div class="row g-3 mt-1">
          <div class="col-md-6">
            <div class="client-detail-card h-100">
              <div class="client-detail-heading">Contact</div>
              <dl class="client-detail-list mb-0">
                <div>
                  <dt>Phone</dt>
                  <dd>{{ clientPrimaryPhone(clientDetails) || '-' }}</dd>
                </div>
                <div>
                  <dt>Email</dt>
                  <dd>{{ clientPrimaryEmail(clientDetails) || '-' }}</dd>
                </div>
                <div>
                  <dt>Address</dt>
                  <dd>{{ clientDetails.address || '-' }}</dd>
                </div>
                <div>
                  <dt>Branch</dt>
                  <dd>{{ clientDetails.branch?.name || '-' }}</dd>
                </div>
              </dl>
            </div>
          </div>
          <div class="col-md-6">
            <div class="client-detail-card h-100">
              <div class="client-detail-heading">Identity & License</div>
              <dl class="client-detail-list mb-0">
                <div>
                  <dt>ID Card</dt>
                  <dd>{{ clientDetails.id_card_number || '-' }}</dd>
                </div>
                <div>
                  <dt>Passport</dt>
                  <dd>{{ clientDetails.passport_number || '-' }}</dd>
                </div>
                <div>
                  <dt>License Number</dt>
                  <dd>{{ clientDetails.driving_license_number || '-' }}</dd>
                </div>
                <div>
                  <dt>License Expiry</dt>
                  <dd>{{ formatDate(clientDetails.license_expiry_date) }}</dd>
                </div>
              </dl>
            </div>
          </div>
          <div v-if="clientDetails.companyClient" class="col-12">
            <div class="client-detail-card">
              <div class="client-detail-heading">Company Information</div>
              <div class="row g-3">
                <div class="col-md-6">
                  <dl class="client-detail-list mb-0">
                    <div>
                      <dt>Company Name</dt>
                      <dd>{{ clientDetails.companyClient.company_name || '-' }}</dd>
                    </div>
                    <div>
                      <dt>Tax Number</dt>
                      <dd>{{ clientDetails.companyClient.tax_number || '-' }}</dd>
                    </div>
                    <div>
                      <dt>Company Address</dt>
                      <dd>{{ clientDetails.companyClient.company_address || '-' }}</dd>
                    </div>
                  </dl>
                </div>
                <div class="col-md-6">
                  <dl class="client-detail-list mb-0">
                    <div>
                      <dt>Contact Person</dt>
                      <dd>{{ clientDetails.companyClient.contact_person || '-' }}</dd>
                    </div>
                    <div>
                      <dt>Contact Phone</dt>
                      <dd>{{ clientDetails.companyClient.contact_phone || '-' }}</dd>
                    </div>
                    <div>
                      <dt>Contact Email</dt>
                      <dd>{{ clientDetails.companyClient.contact_email || '-' }}</dd>
                    </div>
                  </dl>
                </div>
              </div>
            </div>
          </div>
          <div class="col-12">
            <div class="client-detail-card">
              <div class="client-detail-heading">Notes</div>
              <p class="client-notes mb-0">{{ clientDetails.notes || 'No notes added for this client yet.' }}</p>
            </div>
          </div>
        </div>
      </div>
    </CrudModal>
  </section>
</template>

<script setup>
import { computed, onMounted, reactive, ref, watch } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { Modal } from 'bootstrap';
import api, { withLoader, withoutLoader } from '../../services/api';
import DataTable from '../../components/dashboard/DataTable.vue';
import CrudModal from '../../components/dashboard/CrudModal.vue';
import { agencyNavigation } from '../../config/navigation';
import { getModuleConfig } from '../../config/modules';
import { useAuthStore } from '../../stores/auth';
import { useToastStore } from '../../stores/toast';

const route = useRoute();
const router = useRouter();
const auth = useAuthStore();
const toast = useToastStore();

const rows = ref([]);
const search = ref('');
const saving = ref(false);
const editingId = ref(null);
const modalRef = ref(null);
const detailModalRef = ref(null);
const usageMeta = ref(null);
const selectOptions = reactive({});
const searchSelectState = reactive({});
const clientDetails = ref(null);
const form = reactive({});

const scope = computed(() => route.meta.scope ?? 'agency');
const config = computed(() => getModuleConfig(scope.value, route.params.module));
const scopeLabel = computed(() => scope.value === 'admin' ? 'Super Admin Module' : 'Agency Module');
const singularLabel = computed(() => config.value.title.replace(/s$/, ''));
const modalTitle = computed(() => editingId.value ? `Edit ${singularLabel.value}` : `Add ${singularLabel.value}`);
const isBranchesModule = computed(() => scope.value === 'agency' && route.params.module === 'branches');
const isUsersModule = computed(() => scope.value === 'agency' && route.params.module === 'users');
const isVehiclesModule = computed(() => scope.value === 'agency' && route.params.module === 'vehicles');
const isClientsModule = computed(() => scope.value === 'agency' && route.params.module === 'clients');
const usageMetaKey = computed(() => {
  if (isBranchesModule.value) {
    return 'branch_meta';
  }

  if (isUsersModule.value) {
    return 'user_meta';
  }

  if (isVehiclesModule.value) {
    return 'vehicle_meta';
  }

  return null;
});
const usageLimitField = computed(() => {
  if (isBranchesModule.value) {
    return 'branch_limit';
  }

  if (isUsersModule.value) {
    return 'user_limit';
  }

  if (isVehiclesModule.value) {
    return 'vehicle_limit';
  }

  return null;
});
const usageNoun = computed(() => {
  if (isUsersModule.value) {
    return 'user';
  }

  if (isVehiclesModule.value) {
    return 'vehicle';
  }

  return 'branch';
});
const usageEyebrow = computed(() => {
  if (isUsersModule.value) {
    return 'Team Capacity';
  }

  if (isVehiclesModule.value) {
    return 'Fleet Capacity';
  }

  return 'Branch Capacity';
});
const createDisabled = computed(() => Boolean(usageMeta.value?.limit_reached));
const createButtonLabel = computed(() => createDisabled.value ? `${singularLabel.value} Limit Reached` : `Add ${singularLabel.value}`);

function buildInitialForm() {
  const next = {};
  config.value.fields.forEach((field) => {
    next[field.name] = field.type === 'checkbox' ? false : '';
  });
  return next;
}

function initializeSearchSelectState() {
  config.value.fields
    .filter((field) => field.type === 'search-select')
    .forEach((field) => {
      searchSelectState[field.name] = {
        open: false,
        query: '',
      };
    });
}

function dependencyKeys(field) {
  if (!field.dependsOn) {
    return [];
  }

  return Array.isArray(field.dependsOn) ? field.dependsOn : [field.dependsOn];
}

function dependenciesSatisfied(field) {
  return dependencyKeys(field).every((key) => {
    const value = form[key];

    return value !== null && typeof value !== 'undefined' && value !== '';
  });
}

function firstAccessibleAgencyRoute() {
  const items = auth.hasActiveSubscription
    ? agencyNavigation
    : agencyNavigation.filter((item) => ['/subscription', '/agency/support-tickets'].includes(item.to));

  return items.find((item) => auth.hasPermission(item.permission))?.to ?? '/login';
}

function normalizeSelectValue(value) {
  if (value === null || typeof value === 'undefined' || value === '') {
    return '';
  }

  return String(value);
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

function formatDate(value) {
  if (!value) {
    return '-';
  }

  return new Date(value).toLocaleDateString();
}

function clientPrimaryPhone(client) {
  return client?.companyClient?.contact_phone ?? client?.phone ?? '';
}

function clientPrimaryEmail(client) {
  return client?.companyClient?.contact_email ?? client?.email ?? '';
}

function sanitizePhone(phone) {
  return String(phone ?? '').replace(/[^\d]/g, '');
}

function clientWhatsAppUrl(client) {
  const phone = sanitizePhone(clientPrimaryPhone(client));

  return phone ? `https://wa.me/${phone}` : '';
}

function clientEmailUrl(client) {
  const email = clientPrimaryEmail(client);

  return email ? `mailto:${email}` : '';
}

function resolveFieldOptions(field) {
  return selectOptions[field.name] ?? field.options ?? [];
}

function optionLabel(option, field) {
  let label;

  if (typeof field.optionFormatter === 'function') {
    label = field.optionFormatter(option, form);
  } else if (typeof option === 'string' || typeof option === 'number') {
    label = option;
  } else {
    label = option?.[field.optionLabelKey ?? 'label'] ?? option?.label ?? option?.name ?? option?.id ?? 'Option';
  }

  return String(label);
}

function optionDescription(option, field) {
  if (typeof field.optionDescriptionFormatter !== 'function') {
    return '';
  }

  return String(field.optionDescriptionFormatter(option, form) ?? '');
}

function optionValue(option, field) {
  if (typeof option === 'string' || typeof option === 'number') {
    return String(option);
  }

  const value = option?.[field.optionValueKey ?? 'value'] ?? option?.value ?? option?.id ?? '';

  return value === null || typeof value === 'undefined' ? '' : String(value);
}

function resolveFieldPlaceholder(field) {
  if (!dependenciesSatisfied(field) && field.unresolvedPlaceholder) {
    return field.unresolvedPlaceholder;
  }

  return field.placeholder ?? 'Search and select...';
}

async function loadSelectOptions() {
  const asyncFields = config.value.fields.filter((field) => ['select', 'search-select'].includes(field.type) && field.optionsEndpoint);

  if (!asyncFields.length) {
    Object.keys(selectOptions).forEach((key) => {
      delete selectOptions[key];
    });
    return;
  }

  await Promise.all(asyncFields.map((field) => loadFieldOptions(field)));
}

function resolveOptionsEndpoint(field) {
  if (typeof field.optionsEndpoint === 'function') {
    return field.optionsEndpoint(form, { editingId: editingId.value, route });
  }

  return field.optionsEndpoint;
}

async function loadFieldOptions(field) {
  const endpoint = resolveOptionsEndpoint(field);

  if (!endpoint) {
    selectOptions[field.name] = [];
    return;
  }

  const requestConfig = typeof field.optionsRequestConfig === 'function'
    ? field.optionsRequestConfig(form, { editingId: editingId.value, route })
    : (field.optionsRequestConfig ?? {});

  const { data } = await api.get(
    endpoint,
    withoutLoader({
      ...requestConfig,
      params: {
        per_page: 100,
        ...(requestConfig.params ?? {}),
      },
    })
  );

  selectOptions[field.name] = typeof field.optionsTransformer === 'function'
    ? field.optionsTransformer(data, form)
    : (data.data?.data ?? data.data ?? []);
}

async function handleSelectChange(field) {
  if (!field.dependentFields?.length) {
    return;
  }

  await Promise.all(field.dependentFields.map(async (dependentFieldName) => {
    const dependentField = config.value.fields.find(({ name }) => name === dependentFieldName);

    resetDependentField(dependentField);

    if (dependentField?.optionsEndpoint) {
      await loadFieldOptions(dependentField);
    }
  }));
}

function openSearchSelect(field) {
  if (!dependenciesSatisfied(field)) {
    return;
  }

  if (!searchSelectState[field.name]) {
    searchSelectState[field.name] = { open: true, query: '' };
    return;
  }

  searchSelectState[field.name].open = true;
}

function closeSearchSelect(field) {
  window.setTimeout(() => {
    if (searchSelectState[field.name]) {
      searchSelectState[field.name].open = false;
    }
  }, 120);
}

function filteredSearchOptions(field) {
  if (!dependenciesSatisfied(field)) {
    return [];
  }

  const options = resolveFieldOptions(field);
  const query = searchSelectState[field.name]?.query?.trim().toLowerCase() ?? '';

  if (!query) {
    return options.slice(0, 8);
  }

  return options.filter((option) => optionLabel(option, field).toLowerCase().includes(query)).slice(0, 8);
}

function handleSearchSelectInput(field, event) {
  if (!dependenciesSatisfied(field)) {
    return;
  }

  const query = event.target.value;

  if (!searchSelectState[field.name]) {
    searchSelectState[field.name] = { open: true, query };
  } else {
    searchSelectState[field.name].query = query;
    searchSelectState[field.name].open = true;
  }

  if (!query.trim()) {
    form[field.name] = '';
  }

  const exactMatch = resolveFieldOptions(field).find((option) => optionLabel(option, field) === query);

  if (exactMatch) {
    form[field.name] = optionValue(exactMatch, field);
  }
}

function selectSearchOption(field, option) {
  form[field.name] = optionValue(option, field);
  searchSelectState[field.name] = {
    open: false,
    query: optionLabel(option, field),
  };
}

function resetDependentField(field) {
  if (!field) {
    return;
  }

  form[field.name] = '';

  if (searchSelectState[field.name]) {
    searchSelectState[field.name] = {
      open: false,
      query: '',
    };
  }
}

function syncSearchSelectFromRecord(field, record) {
  const relationRecord = field.recordOptionKey ? record[field.recordOptionKey] : null;
  const selectedValue = normalizeSelectValue(record[field.name]);
  const selectedOption = resolveFieldOptions(field).find((option) => optionValue(option, field) === selectedValue);
  const query = selectedOption
    ? optionLabel(selectedOption, field)
    : relationRecord
      ? optionLabel(relationRecord, field)
      : '';

  searchSelectState[field.name] = {
    open: false,
    query,
  };
}

function applyResponseState(data) {
  rows.value = data.data?.data ?? data.data ?? [];

  if (usageMetaKey.value) {
    const limit = usageLimitField.value ? auth.subscription?.plan?.[usageLimitField.value] ?? null : null;
    const nounPlural = `${usageNoun.value}s`;

    usageMeta.value = data[usageMetaKey.value] ?? {
      used: rows.value.length,
      limit,
      remaining: limit == null
        ? null
        : Math.max((limit ?? 0) - rows.value.length, 0),
      unlimited: limit == null,
      limit_reached: limit != null
        ? rows.value.length >= limit
        : false,
      plan_name: auth.subscription?.plan?.name ?? null,
      summary: limit == null
        ? `You are using ${rows.value.length} ${nounPlural}. Your current plan allows unlimited ${nounPlural}.`
        : `You are using ${rows.value.length} of ${limit} ${nounPlural} on your plan.`,
      limit_message: `You have reached the ${usageNoun.value} limit for your current plan.`,
    };
  } else {
    usageMeta.value = null;
  }
}

async function fetchRows() {
  const { data } = await api.get(
    config.value.endpoint,
    withLoader(`Loading ${config.value.title.toLowerCase()}...`, {
      params: { search: search.value },
    })
  );
  applyResponseState(data);
}

async function openCreateModal() {
  if (createDisabled.value) {
    toast.push(usageMeta.value?.limit_message ?? `You have reached the ${usageNoun.value} limit for your current plan.`, 'warning');
    return;
  }

  editingId.value = null;
  Object.assign(form, buildInitialForm());
  initializeSearchSelectState();
  await loadSelectOptions();
  showModal();
}

async function openEditModal(row) {
  try {
    editingId.value = row.id;
    Object.assign(form, buildInitialForm());

    const { data } = await api.get(
      `${config.value.endpoint}/${row.id}`,
      withoutLoader()
    );

    const record = data.data ?? row;

    config.value.fields.forEach((field) => {
      if (field.type === 'json') {
        form[field.name] = record[field.name] ? JSON.stringify(record[field.name], null, 2) : '';
      } else if (field.type === 'checkbox') {
        form[field.name] = Boolean(record[field.name]);
      } else if (field.type === 'search-select') {
        form[field.name] = normalizeSelectValue(record[field.name]);
      } else if (field.type === 'select') {
        form[field.name] = normalizeSelectValue(record[field.name] ?? record.companyClient?.[field.name]);
      } else {
        form[field.name] = record[field.name] ?? record.companyClient?.[field.name] ?? '';
      }
    });

    await loadSelectOptions();

    config.value.fields
      .filter((field) => field.type === 'search-select')
      .forEach((field) => {
        syncSearchSelectFromRecord(field, record);
      });

    showModal();
  } catch (error) {
    toast.push(error.response?.data?.message ?? `Unable to load this ${singularLabel.value.toLowerCase()}.`, 'danger');
  }
}

function showModal() {
  modalRef.value = Modal.getOrCreateInstance(document.getElementById('crud-modal'));
  modalRef.value.show();
}

function closeModal() {
  modalRef.value?.hide();
}

function showDetailsModal() {
  detailModalRef.value = Modal.getOrCreateInstance(document.getElementById('client-details-modal'));
  detailModalRef.value.show();
}

async function openClientDetails(row) {
  const { data } = await api.get(
    `${config.value.endpoint}/${row.id}`,
    withoutLoader()
  );

  clientDetails.value = data.data ?? row;
  showDetailsModal();
}

async function handleTableAction({ action, row }) {
  if (action.action === 'details') {
    try {
      await openClientDetails(row);
    } catch (error) {
      toast.push(error.response?.data?.message ?? 'Unable to load client details.', 'danger');
    }
  }
}

function setFile(field, event) {
  form[field.name] = field.type === 'file-multiple' ? Array.from(event.target.files) : event.target.files[0];
}

async function save() {
  saving.value = true;
  try {
    const payload = new FormData();

    config.value.fields.forEach((field) => {
      const value = form[field.name];

      if (value === '' || value === null || typeof value === 'undefined') {
        return;
      }

      if (field.type === 'checkbox') {
        payload.append(field.name, value ? 1 : 0);
        return;
      }

      if (field.type === 'json') {
        payload.append(field.name, value ? JSON.stringify(JSON.parse(value)) : '');
        return;
      }

      if (field.type === 'file-multiple' && Array.isArray(value)) {
        value.forEach((file) => payload.append(`${field.name}[]`, file));
        return;
      }

      payload.append(field.name, value);
    });

    if (editingId.value) {
      payload.append('_method', 'PUT');
      const updatedUserId = editingId.value;
      const { data } = await api.post(
        `${config.value.endpoint}/${updatedUserId}`,
        payload,
        withLoader(`Saving ${singularLabel.value.toLowerCase()} changes...`)
      );
      if (usageMetaKey.value && data[usageMetaKey.value]) {
        usageMeta.value = data[usageMetaKey.value];
      }
      if (isUsersModule.value && Number(updatedUserId) === Number(auth.user?.id)) {
        await auth.fetchCurrentUser();
        if (!auth.hasPermission(config.value.permission)) {
          await router.replace(firstAccessibleAgencyRoute());
        }
      }
      toast.push(data.message ?? `${singularLabel.value} updated successfully.`);
    } else {
      const { data } = await api.post(
        config.value.endpoint,
        payload,
        withLoader(`Creating ${singularLabel.value.toLowerCase()}...`)
      );
      if (usageMetaKey.value && data[usageMetaKey.value]) {
        usageMeta.value = data[usageMetaKey.value];
      }
      toast.push(data.message ?? `${singularLabel.value} created successfully.`);
    }

    closeModal();
    await fetchRows();
  } catch (error) {
    if (usageMetaKey.value && error.response?.data?.[usageMetaKey.value]) {
      usageMeta.value = error.response.data[usageMetaKey.value];
    }
    toast.push(
      error.response?.data?.errors?.plan?.[0] ?? error.response?.data?.message ?? 'Unable to save this record.',
      'danger'
    );
  } finally {
    saving.value = false;
  }
}

async function removeRow(row) {
  if (!window.confirm(`Delete this ${singularLabel.value.toLowerCase()}?`)) {
    return;
  }

  try {
    await api.delete(
      `${config.value.endpoint}/${row.id}`,
      withLoader(`Deleting ${singularLabel.value.toLowerCase()}...`)
    );
    toast.push(`${singularLabel.value} deleted successfully.`);
    await fetchRows();
  } catch (error) {
    toast.push('Unable to delete this record.', 'danger');
  }
}

onMounted(async () => {
  Object.assign(form, buildInitialForm());
  initializeSearchSelectState();
  await loadSelectOptions();
  await fetchRows();
});

watch(
  () => config.value.fields
    .filter((field) => dependencyKeys(field).length)
    .map((field) => `${field.name}:${dependencyKeys(field).map((key) => form[key] ?? '').join('|')}`)
    .join('||'),
  async (current, previous) => {
    if (!previous || current === previous) {
      return;
    }

    for (const field of config.value.fields.filter((candidate) => dependencyKeys(candidate).length)) {
      if (!dependenciesSatisfied(field)) {
        resetDependentField(field);
        selectOptions[field.name] = [];
        continue;
      }

      await loadFieldOptions(field);

      const selectedValue = normalizeSelectValue(form[field.name]);

      if (!selectedValue) {
        continue;
      }

      const selectedOption = resolveFieldOptions(field).find((option) => optionValue(option, field) === selectedValue);

      if (!selectedOption) {
        resetDependentField(field);
        continue;
      }

      if (searchSelectState[field.name]) {
        searchSelectState[field.name].query = optionLabel(selectedOption, field);
      }
    }
  }
);

watch(
  () => route.params.module,
  async () => {
    Object.assign(form, buildInitialForm());
    editingId.value = null;
    clientDetails.value = null;
    initializeSearchSelectState();
    await loadSelectOptions();
    await fetchRows();
  }
);
</script>

<style scoped>
.branch-usage-card {
  padding: 1.25rem;
  border-radius: 1.25rem;
  border: 1px solid rgba(15, 118, 110, 0.18);
  background:
    radial-gradient(circle at top right, rgba(15, 118, 110, 0.14), transparent 34%),
    linear-gradient(135deg, rgba(255, 255, 255, 0.98), rgba(240, 253, 250, 0.95));
  box-shadow: 0 18px 45px rgba(15, 23, 42, 0.06);
}

.branch-usage-eyebrow {
  font-size: 0.72rem;
  font-weight: 700;
  letter-spacing: 0.14em;
  text-transform: uppercase;
  color: #0f766e;
}

.branch-usage-title {
  font-size: 1.35rem;
  font-weight: 700;
  color: #0f172a;
}

.branch-usage-copy {
  max-width: 56rem;
  color: #475569;
}

.branch-usage-metrics {
  display: flex;
  flex-wrap: wrap;
  gap: 0.75rem;
}

.branch-usage-pill {
  min-width: 8rem;
  padding: 0.85rem 1rem;
  border-radius: 1rem;
  background: rgba(255, 255, 255, 0.8);
  border: 1px solid rgba(148, 163, 184, 0.2);
}

.branch-usage-pill span {
  display: block;
  font-size: 0.72rem;
  font-weight: 700;
  letter-spacing: 0.08em;
  text-transform: uppercase;
  color: #64748b;
}

.branch-usage-pill strong {
  display: block;
  margin-top: 0.2rem;
  font-size: 1.35rem;
  color: #0f172a;
}

.branch-limit-note {
  padding: 0.9rem 1rem;
  border-radius: 0.9rem;
  background: rgba(254, 242, 242, 0.95);
  border: 1px solid rgba(248, 113, 113, 0.18);
  color: #b91c1c;
  font-weight: 600;
}

.client-details-shell {
  display: grid;
  gap: 1rem;
}

.client-hero {
  display: flex;
  flex-direction: column;
  gap: 1rem;
  padding: 1.25rem;
  border-radius: 1.3rem;
  background:
    radial-gradient(circle at top right, rgba(34, 197, 94, 0.16), transparent 32%),
    linear-gradient(135deg, #ffffff, #f8fafc);
  border: 1px solid rgba(148, 163, 184, 0.18);
}

.client-hero-media {
  width: 5.5rem;
  height: 5.5rem;
  border-radius: 50%;
  overflow: hidden;
  background: linear-gradient(135deg, #dbeafe, #eff6ff);
  border: 1px solid rgba(148, 163, 184, 0.24);
  flex-shrink: 0;
}

.client-hero-media img,
.client-hero-fallback {
  width: 100%;
  height: 100%;
}

.client-hero-media img {
  display: block;
  object-fit: cover;
}

.client-hero-fallback {
  display: grid;
  place-items: center;
  font-size: 2rem;
  color: #2563eb;
}

.client-hero-title {
  font-size: 1.45rem;
  font-weight: 700;
  color: #0f172a;
}

.client-hero-subtitle {
  color: #475569;
}

.client-detail-card {
  padding: 1rem;
  border-radius: 1.1rem;
  background: #fff;
  border: 1px solid rgba(148, 163, 184, 0.18);
  box-shadow: 0 16px 32px rgba(15, 23, 42, 0.05);
}

.client-detail-heading {
  margin-bottom: 0.9rem;
  font-size: 0.76rem;
  font-weight: 700;
  letter-spacing: 0.12em;
  text-transform: uppercase;
  color: #0f766e;
}

.client-detail-list {
  display: grid;
  gap: 0.9rem;
}

.client-detail-list dt {
  margin-bottom: 0.2rem;
  font-size: 0.78rem;
  font-weight: 700;
  color: #64748b;
  text-transform: uppercase;
  letter-spacing: 0.06em;
}

.client-detail-list dd {
  margin: 0;
  color: #0f172a;
  font-weight: 500;
  word-break: break-word;
}

.client-notes {
  color: #334155;
  line-height: 1.7;
}

.search-select {
  position: relative;
}

.search-select-menu {
  position: absolute;
  z-index: 30;
  width: 100%;
  margin-top: 0.35rem;
  max-height: 16rem;
  overflow-y: auto;
  border-radius: 1rem;
  background: #fff;
  border: 1px solid rgba(148, 163, 184, 0.22);
  box-shadow: 0 18px 38px rgba(15, 23, 42, 0.12);
}

.search-select-option {
  display: flex;
  flex-direction: column;
  align-items: flex-start;
  gap: 0.2rem;
  width: 100%;
  padding: 0.8rem 0.95rem;
  border: 0;
  background: transparent;
  text-align: left;
  color: #0f172a;
}

.search-select-option:hover {
  background: #f8fafc;
}

.search-select-option-title {
  font-weight: 700;
}

.search-select-option-copy {
  color: #64748b;
  font-size: 0.78rem;
}

.search-select-empty {
  padding: 0.85rem 0.95rem;
  color: #64748b;
}

@media (min-width: 768px) {
  .client-hero {
    flex-direction: row;
    align-items: center;
  }
}
</style>
