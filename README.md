# Rentiva

Rentiva is a multi-tenant SaaS platform for car rental agencies built with Laravel 11, Vue 3, Bootstrap 5, Sanctum SPA authentication, Pinia, Vue Router, MySQL, queued notifications, PDF generation, exports, and activity logs.

## Highlights

- Public marketing website with Home, About, Pricing, Contact, and Support pages
- SPA authentication flow with agency registration, login, forgot/reset password, and profile management
- Manual bank-transfer subscription workflow:
  - agency registers
  - selects monthly or yearly plan
  - sees bank details / RIB
  - uploads payment proof
  - subscription stays pending
  - super admin manually approves or rejects
  - agency gets access after activation
- Super admin workspace for agencies, plans, subscription reviews, support tickets, admin users, and SaaS metrics
- Agency workspace for branches, users, clients, vehicles, reservations, contracts, payments, deposits, maintenance, drivers, expenses, documents, settings, reports, support tickets, notifications, and activity logs
- Strict tenant ownership on agency business data
- Spatie roles/permissions and activity log integration
- PDF contract and receipt generation
- CSV / Excel export foundation via Laravel Excel
- Seeded demo data and production-style MySQL migrations

## Stack

- Backend: Laravel 11
- Frontend: Vue 3 + Vue Router + Pinia
- UI: Bootstrap 5 + Bootstrap Icons + ApexCharts
- Auth: Laravel Sanctum SPA auth
- Database: MySQL
- Permissions: Spatie Laravel Permission
- Audit Logs: Spatie Activitylog
- PDFs: Barryvdh DomPDF
- Exports: Laravel Excel
- Queues: database queue + queued notifications

## Requirements

- PHP 8.2+
- Composer 2+
- Node.js 20+
- MySQL 8+

## Environment

The project is already configured to use:

- `DB_CONNECTION=mysql`
- `DB_DATABASE=rentival`

Default local assumptions in `.env`:

- host: `127.0.0.1`
- port: `3306`
- username: `root`
- password: empty

Adjust them if your MySQL credentials are different.

## Installation

1. Install PHP dependencies:

```bash
composer install
```

2. Install frontend dependencies:

```bash
npm install
```

3. Generate the storage symlink:

```bash
php artisan storage:link
```

4. Run migrations and seed demo data:

```bash
php artisan migrate:fresh --seed
```

5. Start the Laravel server:

```bash
php artisan serve
```

6. In another terminal, start Vite:

```bash
npm run dev
```

7. For queued notifications and future background jobs:

```bash
php artisan queue:work
```

## Production Build

```bash
npm run build
```

## Default Seeded Accounts

- Super Admin
  - email: `admin@rentiva.com`
  - password: `password123`

- Demo Agency Owner
  - email: `client@rentiva.com`
  - password: `password123`

Additional seeded demo users:

- `manager@rentiva.com`
- `accountant@rentiva.com`
- `agent@rentiva.com`

All use password: `password123`

## Manual Subscription Workflow

1. Register an agency account.
2. Go to the subscription page.
3. Select a plan and billing cycle.
4. Review bank account details / RIB.
5. Upload a payment proof file.
6. Log in as super admin.
7. Review the subscription request.
8. Approve or reject manually.
9. The agency dashboard becomes fully accessible only after approval.

## Useful Commands

```bash
php artisan route:list
php artisan test
php artisan queue:work
npm run build
```

## Verified Locally

- `php artisan migrate:fresh --seed`
- `php artisan test`
- `npm run build`

## Project Structure

- `app/Http/Controllers/Api/V1` REST API controllers
- `app/Http/Requests` form request validation
- `app/Models` tenant-aware Eloquent models
- `app/Services` subscription, dashboard, PDF, and export services
- `app/Notifications` queued in-app + email notifications
- `database/migrations` SaaS schema
- `database/seeders` roles, plans, demo accounts, and sample business data
- `resources/js` Vue SPA, layouts, stores, routes, and reusable module pages
- `resources/views/pdf` contract and receipt templates

## Notes

- Notifications are configured to use database + mail channels and are queueable.
- The default mailer is `log`, which is safe for local development.
- The public site and dashboard share one SPA shell served by Laravel.
