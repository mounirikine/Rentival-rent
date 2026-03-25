const roleOptions = ['Owner', 'Manager', 'Reservation Agent', 'Accountant', 'Fleet Manager', 'Driver', 'Viewer'];
const billingStatusOptions = ['pending_payment', 'proof_submitted', 'under_review', 'active', 'rejected', 'suspended', 'expired'];
const trustScoreOptions = Array.from({ length: 11 }, (_, index) => index * 10);
const nationalityOptions = [
  'Afghanistan', 'Albania', 'Algeria', 'Andorra', 'Angola', 'Antigua and Barbuda', 'Argentina', 'Armenia',
  'Australia', 'Austria', 'Azerbaijan', 'Bahamas', 'Bahrain', 'Bangladesh', 'Barbados', 'Belarus', 'Belgium',
  'Belize', 'Benin', 'Bhutan', 'Bolivia', 'Bosnia and Herzegovina', 'Botswana', 'Brazil', 'Brunei', 'Bulgaria',
  'Burkina Faso', 'Burundi', 'Cabo Verde', 'Cambodia', 'Cameroon', 'Canada', 'Central African Republic', 'Chad',
  'Chile', 'China', 'Colombia', 'Comoros', 'Congo', 'Costa Rica', 'Croatia', 'Cuba', 'Cyprus', 'Czech Republic',
  'Democratic Republic of the Congo', 'Denmark', 'Djibouti', 'Dominica', 'Dominican Republic', 'Ecuador', 'Egypt',
  'El Salvador', 'Equatorial Guinea', 'Eritrea', 'Estonia', 'Eswatini', 'Ethiopia', 'Fiji', 'Finland', 'France',
  'Gabon', 'Gambia', 'Georgia', 'Germany', 'Ghana', 'Greece', 'Grenada', 'Guatemala', 'Guinea', 'Guinea-Bissau',
  'Guyana', 'Haiti', 'Honduras', 'Hungary', 'Iceland', 'India', 'Indonesia', 'Iran', 'Iraq', 'Ireland', 'Israel',
  'Italy', 'Ivory Coast', 'Jamaica', 'Japan', 'Jordan', 'Kazakhstan', 'Kenya', 'Kiribati', 'Kuwait', 'Kyrgyzstan',
  'Laos', 'Latvia', 'Lebanon', 'Lesotho', 'Liberia', 'Libya', 'Liechtenstein', 'Lithuania', 'Luxembourg',
  'Madagascar', 'Malawi', 'Malaysia', 'Maldives', 'Mali', 'Malta', 'Marshall Islands', 'Mauritania', 'Mauritius',
  'Mexico', 'Micronesia', 'Moldova', 'Monaco', 'Mongolia', 'Montenegro', 'Morocco', 'Mozambique', 'Myanmar',
  'Namibia', 'Nauru', 'Nepal', 'Netherlands', 'New Zealand', 'Nicaragua', 'Niger', 'Nigeria', 'North Korea',
  'North Macedonia', 'Norway', 'Oman', 'Pakistan', 'Palau', 'Palestine', 'Panama', 'Papua New Guinea', 'Paraguay',
  'Peru', 'Philippines', 'Poland', 'Portugal', 'Qatar', 'Romania', 'Russia', 'Rwanda', 'Saint Kitts and Nevis',
  'Saint Lucia', 'Saint Vincent and the Grenadines', 'Samoa', 'San Marino', 'Sao Tome and Principe', 'Saudi Arabia',
  'Senegal', 'Serbia', 'Seychelles', 'Sierra Leone', 'Singapore', 'Slovakia', 'Slovenia', 'Solomon Islands',
  'Somalia', 'South Africa', 'South Korea', 'South Sudan', 'Spain', 'Sri Lanka', 'Sudan', 'Suriname', 'Sweden',
  'Switzerland', 'Syria', 'Taiwan', 'Tajikistan', 'Tanzania', 'Thailand', 'Timor-Leste', 'Togo', 'Tonga',
  'Trinidad and Tobago', 'Tunisia', 'Turkey', 'Turkmenistan', 'Tuvalu', 'Uganda', 'Ukraine',
  'United Arab Emirates', 'United Kingdom', 'United States', 'Uruguay', 'Uzbekistan', 'Vanuatu', 'Vatican City',
  'Venezuela', 'Vietnam', 'Yemen', 'Zambia', 'Zimbabwe',
];

function clientPrimaryPhone(row) {
  return row.companyClient?.contact_phone ?? row.phone ?? '';
}

function clientPrimaryEmail(row) {
  return row.companyClient?.contact_email ?? row.email ?? '';
}

function sanitizePhone(phone) {
  return String(phone ?? '').replace(/[^\d]/g, '');
}

function clientWhatsAppUrl(row) {
  const phone = sanitizePhone(clientPrimaryPhone(row));

  return phone ? `https://wa.me/${phone}` : '#';
}

function clientEmailUrl(row) {
  const email = clientPrimaryEmail(row);

  return email ? `mailto:${email}` : '#';
}

function branchOptionLabel(option) {
  return `${option?.name ?? ''}${option?.city ? ` - ${option.city}` : ''}`.trim();
}

function clientOptionLabel(option) {
  return `${option?.full_name ?? ''}${option?.phone ? ` - ${option.phone}` : ''}`;
}

function vehicleOptionLabel(option) {
  const brandModel = [option?.brand, option?.model].filter(Boolean).join(' ');
  const plate = option?.plate_number ? ` - ${option.plate_number}` : '';

  return `${brandModel}${plate}`.trim();
}

function reservationVehicleDescription(option) {
  return [
    option?.availability_status,
    option?.availability_note,
    option?.daily_price ? `${option.daily_price} / day` : null,
    option?.branch?.name ? `Branch: ${option.branch.name}` : null,
  ].filter(Boolean).join(' | ');
}

function contractOptionLabel(option) {
  const client = option?.client?.full_name ? ` - ${option.client.full_name}` : '';

  return `${option?.contract_number ?? `Contract #${option?.id ?? ''}`}${client}`;
}

function documentableOptionsEndpoint(form) {
  switch (form.documentable_type) {
    case 'agency':
      return '/auth/me';
    case 'client':
      return '/agency/clients';
    case 'vehicle':
      return '/agency/vehicles';
    case 'driver':
      return '/agency/drivers';
    case 'contract':
      return '/agency/contracts';
    case 'payment':
      return '/agency/payments';
    default:
      return null;
  }
}

function documentableOptionsTransformer(data, form) {
  if (form.documentable_type === 'agency') {
    return data?.data?.agency ? [data.data.agency] : [];
  }

  return data?.data?.data ?? data?.data ?? [];
}

function documentableOptionLabel(option, form) {
  switch (form.documentable_type) {
    case 'agency':
      return option?.name ?? `Agency #${option?.id ?? ''}`;
    case 'client':
      return clientOptionLabel(option);
    case 'vehicle':
      return vehicleOptionLabel(option);
    case 'driver':
      return `${option?.full_name ?? ''}${option?.phone ? ` - ${option.phone}` : ''}`;
    case 'contract':
      return contractOptionLabel(option);
    case 'payment':
      return `Payment #${option?.id ?? ''}${option?.amount ? ` - ${option.amount}` : ''}`;
    default:
      return option?.name ?? option?.full_name ?? option?.title ?? option?.id ?? 'Record';
  }
}

export const adminModules = {
  agencies: {
    title: 'Agencies',
    endpoint: '/admin/agencies',
    columns: [
      { key: 'name', label: 'Agency' },
      { key: 'owner_name', label: 'Owner' },
      { key: 'email', label: 'Email' },
      { key: 'city', label: 'City' },
      { key: 'status', label: 'Status', badge: true },
    ],
    fields: [
      { name: 'name', label: 'Agency Name', type: 'text', required: true },
      { name: 'slug', label: 'Slug', type: 'text', required: true },
      { name: 'owner_name', label: 'Owner Name', type: 'text', required: true },
      { name: 'email', label: 'Email', type: 'email', required: true },
      { name: 'phone', label: 'Phone', type: 'text' },
      { name: 'country', label: 'Country', type: 'text' },
      { name: 'city', label: 'City', type: 'text' },
      { name: 'address', label: 'Address', type: 'text' },
      { name: 'status', label: 'Status', type: 'select', options: ['pending', 'active', 'suspended', 'rejected'] },
      { name: 'logo_path', label: 'Logo', type: 'file' },
    ],
  },
  plans: {
    title: 'Plans',
    endpoint: '/admin/plans',
    columns: [
      { key: 'name', label: 'Plan' },
      { key: 'monthly_price', label: 'Monthly' },
      { key: 'yearly_price', label: 'Yearly' },
      { key: 'vehicle_limit', label: 'Vehicles' },
      { key: 'user_limit', label: 'Users' },
      { key: 'is_active', label: 'Active' },
    ],
    fields: [
      { name: 'name', label: 'Plan Name', type: 'text', required: true },
      { name: 'slug', label: 'Slug', type: 'text', required: true },
      { name: 'monthly_price', label: 'Monthly Price', type: 'number', required: true },
      { name: 'yearly_price', label: 'Yearly Price', type: 'number', required: true },
      { name: 'vehicle_limit', label: 'Vehicle Limit', type: 'number' },
      { name: 'user_limit', label: 'User Limit', type: 'number' },
      { name: 'branch_limit', label: 'Branch Limit', type: 'number' },
      { name: 'storage_limit', label: 'Storage Limit (GB)', type: 'number' },
      { name: 'description', label: 'Description', type: 'textarea' },
      { name: 'feature_flags', label: 'Feature Flags (JSON)', type: 'json' },
      { name: 'is_active', label: 'Active', type: 'checkbox' },
    ],
  },
  'admin-users': {
    title: 'Admin Users',
    endpoint: '/admin/admin-users',
    columns: [
      { key: 'name', label: 'Name' },
      { key: 'email', label: 'Email' },
      { key: 'job_title', label: 'Job Title' },
      { key: 'status', label: 'Status', badge: true },
    ],
    fields: [
      { name: 'name', label: 'Name', type: 'text', required: true },
      { name: 'email', label: 'Email', type: 'email', required: true },
      { name: 'phone', label: 'Phone', type: 'text' },
      { name: 'job_title', label: 'Job Title', type: 'text' },
      { name: 'status', label: 'Status', type: 'select', options: ['active', 'inactive'] },
      { name: 'role', label: 'Role', type: 'select', options: ['Super Admin'] },
      { name: 'password', label: 'Password', type: 'password' },
      { name: 'password_confirmation', label: 'Confirm Password', type: 'password' },
    ],
  },
  'support-tickets': {
    title: 'Support Tickets',
    endpoint: '/admin/support-tickets',
    columns: [
      { key: 'subject', label: 'Subject' },
      { key: 'category', label: 'Category' },
      { key: 'priority', label: 'Priority', badge: true },
      { key: 'status', label: 'Status', badge: true },
    ],
    fields: [
      { name: 'subject', label: 'Subject', type: 'text', required: true },
      { name: 'category', label: 'Category', type: 'text' },
      { name: 'priority', label: 'Priority', type: 'select', options: ['low', 'medium', 'high', 'urgent'] },
      { name: 'status', label: 'Status', type: 'select', options: ['open', 'pending', 'answered', 'closed'] },
      { name: 'message', label: 'Message', type: 'textarea', required: true },
      { name: 'assigned_to', label: 'Assigned User ID', type: 'number' },
      { name: 'admin_note', label: 'Admin Note', type: 'textarea' },
      { name: 'attachment_path', label: 'Attachment', type: 'file' },
    ],
  },
};

export const agencyModules = {
  branches: {
    title: 'Branches',
    endpoint: '/agency/branches',
    permission: 'manage branches',
    columns: [
      { key: 'name', label: 'Branch' },
      { key: 'city', label: 'City' },
      { key: 'manager_name', label: 'Manager' },
      { key: 'phone', label: 'Phone' },
      { key: 'is_active', label: 'Active' },
    ],
    fields: [
      { name: 'name', label: 'Branch Name', type: 'text', required: true },
      { name: 'city', label: 'City', type: 'text' },
      { name: 'address', label: 'Address', type: 'text' },
      { name: 'phone', label: 'Phone', type: 'text' },
      { name: 'manager_name', label: 'Manager', type: 'text' },
      { name: 'is_active', label: 'Active', type: 'checkbox' },
      { name: 'settings', label: 'Settings (JSON)', type: 'json' },
    ],
  },
  users: {
    title: 'Users & Roles',
    endpoint: '/agency/users',
    permission: 'manage users',
    columns: [
      { key: 'name', label: 'Name' },
      { key: 'email', label: 'Email' },
      { key: 'branch.name', label: 'Branch' },
      { key: 'job_title', label: 'Job Title' },
      { key: 'status', label: 'Status', badge: true },
    ],
    fields: [
      { name: 'name', label: 'Name', type: 'text', required: true },
      { name: 'email', label: 'Email', type: 'email', required: true },
      { name: 'phone', label: 'Phone', type: 'text' },
      {
        name: 'branch_id',
        label: 'Branch',
        type: 'select',
        optionsEndpoint: '/agency/branches',
        optionLabelKey: 'name',
        optionValueKey: 'id',
        placeholder: 'Select a branch...',
      },
      { name: 'job_title', label: 'Job Title', type: 'text' },
      { name: 'status', label: 'Status', type: 'select', options: ['active', 'inactive'] },
      { name: 'role', label: 'Role', type: 'select', options: roleOptions, required: true },
      { name: 'password', label: 'Password', type: 'password' },
      { name: 'password_confirmation', label: 'Confirm Password', type: 'password' },
    ],
  },
  clients: {
    title: 'Clients',
    endpoint: '/agency/clients',
    permission: 'manage clients',
    columns: [
      { key: 'profile_photo_path', label: 'Client', type: 'avatar', textKey: 'full_name', subtitleKey: 'email' },
      { key: 'type', label: 'Type', badge: true },
      { key: 'phone', label: 'Phone' },
      { key: 'nationality', label: 'Nationality' },
      { key: 'trust_score', label: 'Trust Score' },
    ],
    fields: [
      { name: 'type', label: 'Type', type: 'select', options: ['individual', 'company'], required: true },
      { name: 'full_name', label: 'Full Name', type: 'text', required: true },
      { name: 'email', label: 'Email', type: 'email' },
      { name: 'phone', label: 'Phone', type: 'text' },
      { name: 'nationality', label: 'Nationality', type: 'select', options: nationalityOptions, placeholder: 'Select nationality...' },
      { name: 'driving_license_number', label: 'License Number', type: 'text' },
      { name: 'license_expiry_date', label: 'License Expiry', type: 'date' },
      { name: 'is_blacklisted', label: 'Blacklisted', type: 'checkbox' },
      { name: 'trust_score', label: 'Trust Score', type: 'select', options: trustScoreOptions, placeholder: 'Select trust score...' },
      { name: 'profile_photo_path', label: 'Profile Photo', type: 'file' },
      { name: 'company_name', label: 'Company Name', type: 'text' },
      { name: 'tax_number', label: 'Tax Number', type: 'text' },
      { name: 'company_address', label: 'Company Address', type: 'text' },
      { name: 'contact_person', label: 'Contact Person', type: 'text' },
      { name: 'contact_phone', label: 'Contact Phone', type: 'text' },
      { name: 'contact_email', label: 'Contact Email', type: 'email' },
    ],
    actions: [
      { label: 'Details', type: 'button', action: 'details', variant: 'btn-outline-dark' },
      { label: 'WhatsApp', type: 'link', url: (row) => clientWhatsAppUrl(row), variant: 'btn-outline-success', showWhen: (row) => Boolean(sanitizePhone(clientPrimaryPhone(row))) },
      { label: 'Email', type: 'link', url: (row) => clientEmailUrl(row), variant: 'btn-outline-secondary', showWhen: (row) => Boolean(clientPrimaryEmail(row)) },
    ],
  },
  vehicles: {
    title: 'Fleet',
    endpoint: '/agency/vehicles',
    permission: 'manage vehicles',
    columns: [
      { key: 'brand', label: 'Brand' },
      { key: 'model', label: 'Model' },
      { key: 'plate_number', label: 'Plate' },
      { key: 'status', label: 'Status', badge: true },
      { key: 'daily_price', label: 'Daily Price' },
    ],
    fields: [
      { name: 'brand', label: 'Brand', type: 'text', required: true },
      { name: 'model', label: 'Model', type: 'text', required: true },
      { name: 'version', label: 'Version', type: 'text' },
      { name: 'year', label: 'Year', type: 'number' },
      { name: 'plate_number', label: 'Plate Number', type: 'text', required: true },
      { name: 'vin', label: 'VIN', type: 'text' },
      { name: 'branch_id', label: 'Branch ID', type: 'number' },
      { name: 'daily_price', label: 'Daily Price', type: 'number', required: true },
      { name: 'weekly_price', label: 'Weekly Price', type: 'number' },
      { name: 'monthly_price', label: 'Monthly Price', type: 'number' },
      { name: 'default_deposit_amount', label: 'Deposit Amount', type: 'number' },
      { name: 'status', label: 'Status', type: 'select', options: ['available', 'reserved', 'rented', 'preparation', 'maintenance', 'breakdown', 'out_of_service', 'sold', 'archived'] },
      { name: 'thumbnail_path', label: 'Thumbnail', type: 'file' },
      { name: 'gallery_images', label: 'Gallery', type: 'file-multiple' },
    ],
  },
  reservations: {
    title: 'Reservations',
    endpoint: '/agency/reservations',
    permission: 'manage reservations',
    columns: [
      { key: 'client.full_name', label: 'Client' },
      { key: 'vehicle.plate_number', label: 'Vehicle' },
      { key: 'pickup_date', label: 'Pickup' },
      { key: 'return_date', label: 'Return' },
      { key: 'status', label: 'Status', badge: true },
    ],
    fields: [
      {
        name: 'client_id',
        label: 'Client',
        type: 'search-select',
        required: true,
        optionsEndpoint: '/agency/clients',
        optionLabelKey: 'full_name',
        optionValueKey: 'id',
        recordOptionKey: 'client',
        placeholder: 'Search and select a client...',
        optionFormatter: (option) => `${option?.full_name ?? ''}${option?.phone ? ` - ${option.phone}` : ''}`,
      },
      { name: 'pickup_date', label: 'Pickup Date', type: 'date', required: true },
      { name: 'pickup_time', label: 'Pickup Time', type: 'time', required: true },
      { name: 'return_date', label: 'Return Date', type: 'date', required: true },
      { name: 'return_time', label: 'Return Time', type: 'time', required: true },
      {
        name: 'vehicle_id',
        label: 'Available Vehicle',
        type: 'search-select',
        required: true,
        optionsEndpoint: (form) => form.pickup_date && form.return_date ? '/agency/reservations/availability' : null,
        optionsRequestConfig: (form, context) => ({
          params: {
            pickup_date: form.pickup_date,
            return_date: form.return_date,
            ignore_reservation_id: context.editingId ?? undefined,
          },
        }),
        optionLabelKey: 'plate_number',
        optionValueKey: 'id',
        recordOptionKey: 'vehicle',
        placeholder: 'Search and select an available vehicle...',
        unresolvedPlaceholder: 'Select pickup and return dates first...',
        dependsOn: ['pickup_date', 'return_date'],
        optionFormatter: vehicleOptionLabel,
        optionDescriptionFormatter: reservationVehicleDescription,
      },
      {
        name: 'driver_id',
        label: 'Driver',
        type: 'search-select',
        optionsEndpoint: '/agency/drivers',
        optionLabelKey: 'full_name',
        optionValueKey: 'id',
        recordOptionKey: 'driver',
        placeholder: 'Search and select a driver...',
        optionFormatter: (option) => `${option?.full_name ?? ''}${option?.phone ? ` - ${option.phone}` : ''}`,
      },
      { name: 'pickup_location', label: 'Pickup Location', type: 'text' },
      { name: 'return_location', label: 'Return Location', type: 'text' },
      { name: 'with_driver', label: 'With Driver', type: 'checkbox' },
      { name: 'total_amount', label: 'Total Amount', type: 'number' },
      { name: 'status', label: 'Status', type: 'select', options: ['draft', 'pending', 'confirmed', 'ongoing', 'completed', 'cancelled', 'no_show', 'expired'] },
    ],
  },
  contracts: {
    title: 'Contracts',
    endpoint: '/agency/contracts',
    permission: 'manage contracts',
    columns: [
      { key: 'contract_number', label: 'Contract' },
      { key: 'client.full_name', label: 'Client' },
      { key: 'vehicle.plate_number', label: 'Vehicle' },
      { key: 'total', label: 'Total' },
      { key: 'status', label: 'Status', badge: true },
    ],
    fields: [
      {
        name: 'reservation_id',
        label: 'Reservation',
        type: 'search-select',
        optionsEndpoint: '/agency/reservations',
        optionLabelKey: 'id',
        optionValueKey: 'id',
        recordOptionKey: 'reservation',
        placeholder: 'Search and select a reservation...',
        optionFormatter: (option) => {
          const client = option?.client?.full_name ? ` - ${option.client.full_name}` : '';
          const vehicle = option?.vehicle?.plate_number ? ` - ${option.vehicle.plate_number}` : '';
          return `Reservation #${option?.id ?? ''}${client}${vehicle}`;
        },
      },
      {
        name: 'client_id',
        label: 'Client',
        type: 'search-select',
        required: true,
        optionsEndpoint: '/agency/clients',
        optionLabelKey: 'full_name',
        optionValueKey: 'id',
        recordOptionKey: 'client',
        placeholder: 'Search and select a client...',
        optionFormatter: (option) => `${option?.full_name ?? ''}${option?.phone ? ` - ${option.phone}` : ''}`,
      },
      {
        name: 'vehicle_id',
        label: 'Vehicle',
        type: 'search-select',
        required: true,
        optionsEndpoint: '/agency/vehicles',
        optionLabelKey: 'plate_number',
        optionValueKey: 'id',
        recordOptionKey: 'vehicle',
        placeholder: 'Search and select a vehicle...',
        optionFormatter: (option) => {
          const brandModel = [option?.brand, option?.model].filter(Boolean).join(' ');
          const plate = option?.plate_number ? ` - ${option.plate_number}` : '';
          return `${brandModel}${plate}`.trim();
        },
      },
      {
        name: 'driver_id',
        label: 'Driver',
        type: 'search-select',
        optionsEndpoint: '/agency/drivers',
        optionLabelKey: 'full_name',
        optionValueKey: 'id',
        recordOptionKey: 'driver',
        placeholder: 'Search and select a driver...',
        optionFormatter: (option) => `${option?.full_name ?? ''}${option?.phone ? ` - ${option.phone}` : ''}`,
      },
      { name: 'start_datetime', label: 'Start', type: 'datetime-local', required: true },
      { name: 'end_datetime', label: 'End', type: 'datetime-local', required: true },
      { name: 'subtotal', label: 'Subtotal', type: 'number' },
      { name: 'tax', label: 'Tax', type: 'number' },
      { name: 'extra_fees', label: 'Extra Fees', type: 'number' },
      { name: 'deposit', label: 'Deposit', type: 'number' },
      { name: 'total', label: 'Total', type: 'number' },
      { name: 'status', label: 'Status', type: 'select', options: ['draft', 'active', 'completed', 'cancelled', 'closed'] },
      { name: 'signed_contract_path', label: 'Signed Contract', type: 'file' },
      { name: 'metadata', label: 'Metadata (JSON)', type: 'json' },
    ],
    actions: [
      { label: 'PDF', type: 'link', url: (row) => `/api/v1/agency/contracts/${row.id}/pdf` },
    ],
  },
  payments: {
    title: 'Payments',
    endpoint: '/agency/payments',
    permission: 'manage payments',
    columns: [
      { key: 'client.full_name', label: 'Client' },
      { key: 'amount', label: 'Amount' },
      { key: 'payment_method', label: 'Method' },
      { key: 'payment_date', label: 'Date' },
      { key: 'status', label: 'Status', badge: true },
    ],
    fields: [
      {
        name: 'contract_id',
        label: 'Contract',
        type: 'search-select',
        optionsEndpoint: '/agency/contracts',
        optionLabelKey: 'contract_number',
        optionValueKey: 'id',
        recordOptionKey: 'contract',
        placeholder: 'Search and select a contract...',
        optionFormatter: (option) => {
          const client = option?.client?.full_name ? ` - ${option.client.full_name}` : '';
          return `${option?.contract_number ?? `Contract #${option?.id ?? ''}`}${client}`;
        },
      },
      {
        name: 'reservation_id',
        label: 'Reservation',
        type: 'search-select',
        optionsEndpoint: '/agency/reservations',
        optionLabelKey: 'id',
        optionValueKey: 'id',
        recordOptionKey: 'reservation',
        placeholder: 'Search and select a reservation...',
        optionFormatter: (option) => {
          const client = option?.client?.full_name ? ` - ${option.client.full_name}` : '';
          const vehicle = option?.vehicle?.plate_number ? ` - ${option.vehicle.plate_number}` : '';
          return `Reservation #${option?.id ?? ''}${client}${vehicle}`;
        },
      },
      {
        name: 'client_id',
        label: 'Client',
        type: 'search-select',
        required: true,
        optionsEndpoint: '/agency/clients',
        optionLabelKey: 'full_name',
        optionValueKey: 'id',
        recordOptionKey: 'client',
        placeholder: 'Search and select a client...',
        optionFormatter: (option) => `${option?.full_name ?? ''}${option?.phone ? ` - ${option.phone}` : ''}`,
      },
      { name: 'amount', label: 'Amount', type: 'number', required: true },
      { name: 'payment_method', label: 'Method', type: 'select', options: ['cash', 'bank_transfer', 'card', 'cheque'], required: true },
      { name: 'payment_date', label: 'Payment Date', type: 'date', required: true },
      { name: 'status', label: 'Status', type: 'select', options: ['pending', 'paid', 'partial', 'failed', 'refunded'] },
      { name: 'proof_path', label: 'Proof', type: 'file' },
    ],
    actions: [
      { label: 'Receipt', type: 'link', url: (row) => `/api/v1/agency/payments/${row.id}/receipt` },
    ],
  },
  deposits: {
    title: 'Deposits',
    endpoint: '/agency/deposits',
    permission: 'manage deposits',
    columns: [
      { key: 'contract.contract_number', label: 'Contract' },
      { key: 'amount', label: 'Amount' },
      { key: 'method', label: 'Method' },
      { key: 'status', label: 'Status', badge: true },
    ],
    fields: [
      {
        name: 'contract_id',
        label: 'Contract',
        type: 'search-select',
        required: true,
        optionsEndpoint: '/agency/contracts',
        optionLabelKey: 'contract_number',
        optionValueKey: 'id',
        recordOptionKey: 'contract',
        placeholder: 'Search and select a contract...',
        optionFormatter: (option) => {
          const client = option?.client?.full_name ? ` - ${option.client.full_name}` : '';
          return `${option?.contract_number ?? `Contract #${option?.id ?? ''}`}${client}`;
        },
      },
      {
        name: 'client_id',
        label: 'Client',
        type: 'search-select',
        required: true,
        optionsEndpoint: '/agency/clients',
        optionLabelKey: 'full_name',
        optionValueKey: 'id',
        recordOptionKey: 'client',
        placeholder: 'Search and select a client...',
        optionFormatter: (option) => `${option?.full_name ?? ''}${option?.phone ? ` - ${option.phone}` : ''}`,
      },
      {
        name: 'vehicle_id',
        label: 'Vehicle',
        type: 'search-select',
        required: true,
        optionsEndpoint: '/agency/vehicles',
        optionLabelKey: 'plate_number',
        optionValueKey: 'id',
        recordOptionKey: 'vehicle',
        placeholder: 'Search and select a vehicle...',
        optionFormatter: (option) => {
          const brandModel = [option?.brand, option?.model].filter(Boolean).join(' ');
          const plate = option?.plate_number ? ` - ${option.plate_number}` : '';
          return `${brandModel}${plate}`.trim();
        },
      },
      { name: 'amount', label: 'Amount', type: 'number', required: true },
      { name: 'method', label: 'Method', type: 'text', required: true },
      { name: 'collected_at', label: 'Collected At', type: 'datetime-local' },
      { name: 'returned_at', label: 'Returned At', type: 'datetime-local' },
      { name: 'returned_amount', label: 'Returned Amount', type: 'number' },
      { name: 'deduction_amount', label: 'Deduction Amount', type: 'number' },
      { name: 'deduction_reason', label: 'Deduction Reason', type: 'textarea' },
      { name: 'status', label: 'Status', type: 'select', options: ['pending', 'collected', 'partially_returned', 'returned', 'retained'] },
    ],
  },
  'maintenance-records': {
    title: 'Maintenance',
    endpoint: '/agency/maintenance-records',
    permission: 'manage maintenance',
    columns: [
      { key: 'title', label: 'Title' },
      { key: 'type', label: 'Type' },
      { key: 'provider', label: 'Provider' },
      { key: 'cost', label: 'Cost' },
      { key: 'status', label: 'Status', badge: true },
    ],
    fields: [
      {
        name: 'vehicle_id',
        label: 'Vehicle',
        type: 'search-select',
        required: true,
        optionsEndpoint: '/agency/vehicles',
        optionLabelKey: 'plate_number',
        optionValueKey: 'id',
        recordOptionKey: 'vehicle',
        placeholder: 'Search and select a vehicle...',
        optionFormatter: vehicleOptionLabel,
      },
      {
        name: 'branch_id',
        label: 'Branch',
        type: 'search-select',
        optionsEndpoint: '/agency/branches',
        optionLabelKey: 'name',
        optionValueKey: 'id',
        recordOptionKey: 'branch',
        placeholder: 'Search and select a branch...',
        optionFormatter: branchOptionLabel,
      },
      { name: 'type', label: 'Type', type: 'text', required: true },
      { name: 'title', label: 'Title', type: 'text', required: true },
      { name: 'provider', label: 'Provider', type: 'text' },
      { name: 'start_date', label: 'Start Date', type: 'date' },
      { name: 'end_date', label: 'End Date', type: 'date' },
      { name: 'mileage', label: 'Mileage', type: 'number' },
      { name: 'cost', label: 'Cost', type: 'number' },
      { name: 'status', label: 'Status', type: 'select', options: ['scheduled', 'in_progress', 'completed', 'cancelled'] },
      { name: 'invoice_attachment_path', label: 'Invoice', type: 'file' },
    ],
  },
  drivers: {
    title: 'Drivers',
    endpoint: '/agency/drivers',
    permission: 'manage drivers',
    columns: [
      { key: 'full_name', label: 'Driver' },
      { key: 'phone', label: 'Phone' },
      { key: 'license_number', label: 'License' },
      { key: 'status', label: 'Status', badge: true },
    ],
    fields: [
      { name: 'full_name', label: 'Full Name', type: 'text', required: true },
      { name: 'branch_id', label: 'Branch ID', type: 'number' },
      { name: 'phone', label: 'Phone', type: 'text' },
      { name: 'email', label: 'Email', type: 'email' },
      { name: 'id_number', label: 'ID Number', type: 'text' },
      { name: 'license_number', label: 'License Number', type: 'text' },
      { name: 'license_expiry', label: 'License Expiry', type: 'date' },
      { name: 'status', label: 'Status', type: 'select', options: ['active', 'inactive'] },
      { name: 'photo_path', label: 'Photo', type: 'file' },
    ],
  },
  expenses: {
    title: 'Expenses',
    endpoint: '/agency/expenses',
    permission: 'manage expenses',
    columns: [
      { key: 'category', label: 'Category' },
      { key: 'title', label: 'Title' },
      { key: 'amount', label: 'Amount' },
      { key: 'expense_date', label: 'Date' },
    ],
    fields: [
      {
        name: 'branch_id',
        label: 'Branch',
        type: 'search-select',
        optionsEndpoint: '/agency/branches',
        optionLabelKey: 'name',
        optionValueKey: 'id',
        recordOptionKey: 'branch',
        placeholder: 'Search and select a branch...',
        optionFormatter: branchOptionLabel,
      },
      {
        name: 'vehicle_id',
        label: 'Vehicle',
        type: 'search-select',
        optionsEndpoint: '/agency/vehicles',
        optionLabelKey: 'plate_number',
        optionValueKey: 'id',
        recordOptionKey: 'vehicle',
        placeholder: 'Search and select a vehicle...',
        optionFormatter: vehicleOptionLabel,
      },
      { name: 'category', label: 'Category', type: 'text', required: true },
      { name: 'title', label: 'Title', type: 'text', required: true },
      { name: 'amount', label: 'Amount', type: 'number', required: true },
      { name: 'expense_date', label: 'Expense Date', type: 'date', required: true },
      { name: 'payment_method', label: 'Method', type: 'text' },
      { name: 'supplier', label: 'Supplier', type: 'text' },
      { name: 'attachment_path', label: 'Attachment', type: 'file' },
      { name: 'notes', label: 'Notes', type: 'textarea' },
    ],
  },
  documents: {
    title: 'Documents',
    endpoint: '/agency/documents',
    permission: 'manage documents',
    columns: [
      { key: 'title', label: 'Title' },
      { key: 'type', label: 'Type' },
      { key: 'expiry_date', label: 'Expiry' },
    ],
    fields: [
      {
        name: 'documentable_type',
        label: 'Entity Type',
        type: 'select',
        options: ['agency', 'client', 'vehicle', 'driver', 'contract', 'payment'],
        required: true,
        dependentFields: ['documentable_id'],
      },
      {
        name: 'documentable_id',
        label: 'Entity',
        type: 'search-select',
        required: true,
        optionsEndpoint: documentableOptionsEndpoint,
        optionsTransformer: documentableOptionsTransformer,
        optionLabelKey: 'id',
        optionValueKey: 'id',
        recordOptionKey: 'documentable',
        placeholder: 'Search and select an entity...',
        dependsOn: 'documentable_type',
        optionFormatter: (option, form) => documentableOptionLabel(option, form),
      },
      { name: 'type', label: 'Type', type: 'text', required: true },
      { name: 'title', label: 'Title', type: 'text', required: true },
      { name: 'expiry_date', label: 'Expiry Date', type: 'date' },
      { name: 'tags', label: 'Tags (JSON)', type: 'json' },
      { name: 'notes', label: 'Notes', type: 'textarea' },
      { name: 'file_path', label: 'File', type: 'file', required: true },
    ],
  },
  settings: {
    title: 'Settings',
    endpoint: '/agency/settings',
    permission: 'manage settings',
    columns: [
      { key: 'group', label: 'Group' },
      { key: 'key', label: 'Key' },
      { key: 'is_public', label: 'Public' },
    ],
    fields: [
      { name: 'group', label: 'Group', type: 'text', required: true },
      { name: 'key', label: 'Key', type: 'text', required: true },
      { name: 'value', label: 'Value (JSON)', type: 'json' },
      { name: 'is_public', label: 'Public', type: 'checkbox' },
    ],
  },
  'support-tickets': {
    title: 'Support Tickets',
    endpoint: '/agency/support-tickets',
    permission: 'manage support tickets',
    columns: [
      { key: 'subject', label: 'Subject' },
      { key: 'category', label: 'Category' },
      { key: 'priority', label: 'Priority', badge: true },
      { key: 'status', label: 'Status', badge: true },
    ],
    fields: [
      { name: 'subject', label: 'Subject', type: 'text', required: true },
      { name: 'category', label: 'Category', type: 'text' },
      { name: 'priority', label: 'Priority', type: 'select', options: ['low', 'medium', 'high', 'urgent'] },
      { name: 'status', label: 'Status', type: 'select', options: ['open', 'pending', 'answered', 'closed'] },
      { name: 'message', label: 'Message', type: 'textarea', required: true },
      { name: 'attachment_path', label: 'Attachment', type: 'file' },
    ],
  },
};

export function getModuleConfig(scope, module) {
  if (scope === 'admin') {
    return adminModules[module];
  }

  return agencyModules[module];
}

export const subscriptionStatusOptions = billingStatusOptions;
