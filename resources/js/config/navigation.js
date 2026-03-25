export const publicLinks = [
  { name: 'Home', to: '/' },
  { name: 'About', to: '/about' },
  { name: 'Pricing', to: '/pricing' },
  { name: 'Contact', to: '/contact' },
  { name: 'Support', to: '/support' },
];

export const adminNavigation = [
  { label: 'Dashboard', to: '/admin', icon: 'bi-grid' },
  { label: 'Agencies', to: '/admin/agencies', icon: 'bi-buildings' },
  { label: 'Plans', to: '/admin/plans', icon: 'bi-gem' },
  { label: 'Subscriptions', to: '/admin/subscriptions', icon: 'bi-bank2' },
  { label: 'Support Tickets', to: '/admin/support-tickets', icon: 'bi-headset' },
  { label: 'Admin Users', to: '/admin/admin-users', icon: 'bi-shield-lock' },
];

export const agencyNavigation = [
  { label: 'Dashboard', to: '/agency', icon: 'bi-grid', permission: 'view dashboard' },
  { label: 'Subscription', to: '/subscription', icon: 'bi-bank2', permission: 'manage subscriptions' },
  { label: 'Branches', to: '/agency/branches', icon: 'bi-geo-alt', permission: 'manage branches' },
  { label: 'Users', to: '/agency/users', icon: 'bi-people', permission: 'manage users' },
  { label: 'Clients', to: '/agency/clients', icon: 'bi-person-vcard', permission: 'manage clients' },
  { label: 'Vehicles', to: '/agency/vehicles', icon: 'bi-car-front', permission: 'manage vehicles' },
  { label: 'Reservations', to: '/agency/reservations', icon: 'bi-calendar-check', permission: 'manage reservations' },
  { label: 'Contracts', to: '/agency/contracts', icon: 'bi-file-earmark-text', permission: 'manage contracts' },
  { label: 'Payments', to: '/agency/payments', icon: 'bi-cash-stack', permission: 'manage payments' },
  { label: 'Deposits', to: '/agency/deposits', icon: 'bi-safe', permission: 'manage deposits' },
  { label: 'Maintenance', to: '/agency/maintenance-records', icon: 'bi-tools', permission: 'manage maintenance' },
  { label: 'Drivers', to: '/agency/drivers', icon: 'bi-person-badge', permission: 'manage drivers' },
  { label: 'Expenses', to: '/agency/expenses', icon: 'bi-receipt', permission: 'manage expenses' },
  { label: 'Documents', to: '/agency/documents', icon: 'bi-folder2-open', permission: 'manage documents' },
  { label: 'Settings', to: '/agency/settings', icon: 'bi-sliders', permission: 'manage settings' },
  { label: 'Support Tickets', to: '/agency/support-tickets', icon: 'bi-chat-left-text', permission: 'manage support tickets' },
];
