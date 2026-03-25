<?php

namespace Database\Seeders;

use App\Models\Agency;
use App\Models\Branch;
use App\Models\Client;
use App\Models\CompanyClient;
use App\Models\Contract;
use App\Models\Deposit;
use App\Models\Document;
use App\Models\Driver;
use App\Models\Expense;
use App\Models\MaintenanceRecord;
use App\Models\Payment;
use App\Models\Plan;
use App\Models\Reservation;
use App\Models\Setting;
use App\Models\Subscription;
use App\Models\SubscriptionPayment;
use App\Models\SupportMessage;
use App\Models\SupportTicket;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\VehicleDocument;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@rentiva.com'],
            [
                'name' => 'Rentiva Super Admin',
                'agency_id' => null,
                'branch_id' => null,
                'phone' => '+212600000001',
                'country' => 'Morocco',
                'city' => 'Casablanca',
                'address' => 'Rentiva HQ',
                'job_title' => 'Super Admin',
                'status' => 'active',
                'is_super_admin' => true,
                'email_verified_at' => now(),
                'password' => Hash::make('password123'),
            ]
        );

        $admin->syncRoles(['Super Admin']);

        $agency = Agency::updateOrCreate(
            ['slug' => 'demo-drive'],
            [
                'uuid' => (string) Str::uuid(),
                'name' => 'Demo Drive Agency',
                'slug' => 'demo-drive',
                'owner_name' => 'Demo Agency Owner',
                'email' => 'client@rentiva.com',
                'phone' => '+212600000010',
                'country' => 'Morocco',
                'city' => 'Casablanca',
                'address' => 'Boulevard Demo, Casablanca',
                'language' => 'en',
                'currency' => 'MAD',
                'timezone' => 'Africa/Casablanca',
                'bank_details' => config('rentiva.bank_transfer'),
                'status' => 'active',
                'activated_at' => now(),
            ]
        );

        $mainBranch = Branch::updateOrCreate(
            ['agency_id' => $agency->id, 'name' => 'Casablanca Center'],
            [
                'city' => 'Casablanca',
                'address' => 'Center Ville, Casablanca',
                'phone' => '+212600000011',
                'manager_name' => 'Main Branch Manager',
                'is_active' => true,
            ]
        );

        $secondaryBranch = Branch::updateOrCreate(
            ['agency_id' => $agency->id, 'name' => 'Rabat Station'],
            [
                'city' => 'Rabat',
                'address' => 'Agdal, Rabat',
                'phone' => '+212600000012',
                'manager_name' => 'Rabat Branch Manager',
                'is_active' => true,
            ]
        );

        $owner = User::updateOrCreate(
            ['email' => 'client@rentiva.com'],
            [
                'agency_id' => $agency->id,
                'branch_id' => $mainBranch->id,
                'name' => 'Demo Agency Owner',
                'phone' => '+212600000013',
                'country' => 'Morocco',
                'city' => 'Casablanca',
                'address' => 'Boulevard Demo, Casablanca',
                'job_title' => 'Owner',
                'status' => 'active',
                'email_verified_at' => now(),
                'password' => Hash::make('password123'),
            ]
        );

        $owner->syncRoles(['Owner']);

        $manager = User::factory()->forBranch($mainBranch)->create([
            'agency_id' => $agency->id,
            'email' => 'manager@rentiva.com',
            'name' => 'Agency Manager',
            'password' => Hash::make('password123'),
            'job_title' => 'Manager',
        ]);
        $manager->syncRoles(['Manager']);

        $accountant = User::factory()->forBranch($secondaryBranch)->create([
            'agency_id' => $agency->id,
            'email' => 'accountant@rentiva.com',
            'name' => 'Agency Accountant',
            'password' => Hash::make('password123'),
            'job_title' => 'Accountant',
        ]);
        $accountant->syncRoles(['Accountant']);

        $reservationAgent = User::factory()->forBranch($mainBranch)->create([
            'agency_id' => $agency->id,
            'email' => 'agent@rentiva.com',
            'name' => 'Reservation Agent',
            'password' => Hash::make('password123'),
            'job_title' => 'Reservation Agent',
        ]);
        $reservationAgent->syncRoles(['Reservation Agent']);

        $plan = Plan::query()->where('slug', 'pro')->firstOrFail();

        $subscription = Subscription::updateOrCreate(
            ['agency_id' => $agency->id, 'status' => 'active'],
            [
                'plan_id' => $plan->id,
                'billing_cycle' => 'monthly',
                'price' => $plan->monthly_price,
                'start_date' => now()->startOfMonth(),
                'end_date' => now()->endOfMonth(),
                'renewal_due_date' => now()->endOfMonth(),
                'activated_at' => now()->subDays(7),
                'status' => 'active',
            ]
        );

        SubscriptionPayment::updateOrCreate(
            ['subscription_id' => $subscription->id],
            [
                'agency_id' => $agency->id,
                'reviewed_by' => $admin->id,
                'amount' => $subscription->price,
                'transfer_date' => now()->subDays(9)->toDateString(),
                'proof_path' => 'demo/subscriptions/proof.pdf',
                'proof_original_name' => 'transfer-proof.pdf',
                'notes' => 'Demo bank transfer proof.',
                'status' => 'approved',
                'reviewed_at' => now()->subDays(7),
                'admin_note' => 'Payment verified and subscription activated.',
            ]
        );

        $clients = Client::factory()
            ->count(5)
            ->create([
                'agency_id' => $agency->id,
                'branch_id' => $mainBranch->id,
            ]);

        $companyClient = Client::factory()->create([
            'agency_id' => $agency->id,
            'branch_id' => $secondaryBranch->id,
            'type' => 'company',
            'full_name' => 'Acme Corporate Fleet',
            'email' => 'fleet@acme.example',
            'phone' => '+212611111111',
        ]);

        CompanyClient::updateOrCreate(
            ['client_id' => $companyClient->id],
            [
                'agency_id' => $agency->id,
                'company_name' => 'Acme Corporate Fleet',
                'tax_number' => 'TAX-552299',
                'company_address' => 'Business District, Casablanca',
                'contact_person' => 'Yassine Corporate',
                'contact_phone' => '+212622222222',
                'contact_email' => 'contact@acme.example',
            ]
        );

        $drivers = Driver::factory()
            ->count(3)
            ->create([
                'agency_id' => $agency->id,
                'branch_id' => $mainBranch->id,
            ]);

        $vehicles = Vehicle::factory()
            ->count(8)
            ->create([
                'agency_id' => $agency->id,
                'branch_id' => $mainBranch->id,
            ]);

        $vehicles->each(function (Vehicle $vehicle, int $index) use ($agency) {
            VehicleDocument::create([
                'agency_id' => $agency->id,
                'vehicle_id' => $vehicle->id,
                'type' => 'insurance',
                'title' => $vehicle->plate_number.' Insurance',
                'file_path' => 'demo/vehicles/insurance.pdf',
                'issued_at' => now()->subMonths(6),
                'expiry_date' => now()->addMonths(6),
                'status' => 'valid',
            ]);
        });

        $reservations = collect(range(1, 6))->map(function () use ($agency, $mainBranch, $clients, $drivers, $vehicles) {
            return Reservation::factory()->create([
                'agency_id' => $agency->id,
                'branch_id' => $mainBranch->id,
                'client_id' => $clients->random()->id,
                'vehicle_id' => $vehicles->random()->id,
                'driver_id' => $drivers->random()->id,
            ]);
        });

        $contracts = $reservations->take(3)->map(function (Reservation $reservation) use ($agency, $mainBranch) {
            return Contract::factory()->create([
                'agency_id' => $agency->id,
                'branch_id' => $mainBranch->id,
                'reservation_id' => $reservation->id,
                'client_id' => $reservation->client_id,
                'vehicle_id' => $reservation->vehicle_id,
                'driver_id' => $reservation->driver_id,
                'status' => 'active',
            ]);
        });

        $contracts->each(function (Contract $contract) use ($agency, $mainBranch) {
            Payment::factory()->create([
                'agency_id' => $agency->id,
                'branch_id' => $mainBranch->id,
                'contract_id' => $contract->id,
                'client_id' => $contract->client_id,
                'status' => 'paid',
            ]);
        });

        Deposit::updateOrCreate(
            ['contract_id' => $contracts->first()->id],
            [
                'agency_id' => $agency->id,
                'client_id' => $contracts->first()->client_id,
                'vehicle_id' => $contracts->first()->vehicle_id,
                'amount' => 450,
                'method' => 'cash',
                'collected_at' => now()->subDays(2),
                'status' => 'collected',
            ]
        );

        Expense::factory()
            ->count(6)
            ->create([
                'agency_id' => $agency->id,
                'branch_id' => $mainBranch->id,
                'vehicle_id' => $vehicles->random()->id,
            ]);

        MaintenanceRecord::factory()
            ->count(4)
            ->create([
                'agency_id' => $agency->id,
                'branch_id' => $mainBranch->id,
                'vehicle_id' => $vehicles->random()->id,
            ]);

        Document::create([
            'agency_id' => $agency->id,
            'uploaded_by' => $owner->id,
            'documentable_type' => Agency::class,
            'documentable_id' => $agency->id,
            'type' => 'agency-license',
            'title' => 'Agency License',
            'file_path' => 'demo/documents/agency-license.pdf',
            'expiry_date' => now()->addMonths(8),
        ]);

        $ticket = SupportTicket::create([
            'agency_id' => $agency->id,
            'user_id' => $owner->id,
            'subject' => 'Need help with a contract export',
            'category' => 'support',
            'priority' => 'high',
            'status' => 'answered',
            'message' => 'Can you confirm how to export a signed contract as PDF?',
            'assigned_to' => $admin->id,
            'last_replied_at' => now()->subDay(),
        ]);

        SupportMessage::create([
            'support_ticket_id' => $ticket->id,
            'user_id' => $admin->id,
            'message' => 'Yes. Open the contract details and use the PDF action from the top bar.',
            'is_internal' => false,
        ]);

        Setting::updateOrCreate(
            ['agency_id' => $agency->id, 'group' => 'branding', 'key' => 'primary_color'],
            ['value' => ['hex' => '#1f4e79'], 'is_public' => false]
        );

        Setting::updateOrCreate(
            ['agency_id' => $agency->id, 'group' => 'billing', 'key' => 'bank_details'],
            ['value' => config('rentiva.bank_transfer'), 'is_public' => false]
        );

        activity()
            ->causedBy($admin)
            ->performedOn($agency)
            ->withProperties(['agency_id' => $agency->id])
            ->log('Activated demo agency subscription');
    }
}
