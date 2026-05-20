<?php

namespace Database\Seeders;

use App\Models\Borrower;
use App\Models\Loan;
use App\Models\LoanType;
use App\Models\Payment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Wiping existing data...');
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        DB::table('payments')->truncate();
        DB::table('loans')->truncate();
        DB::table('borrowers')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        // ── Admin user ────────────────────────────────────────────────
        User::firstOrCreate(
            ['email' => 'admin@quicklend.com'],
            ['name' => 'Admin', 'password' => Hash::make('admin123')]
        );

        // ── Loan Types ────────────────────────────────────────────────
        $this->command->info('Seeding loan types...');
        foreach ([
            ['name' => 'Emergency Loan',    'description' => 'Short-term emergency cash for urgent needs.',        'default_interest_rate' => 5.00,  'max_term_days' => 60,  'is_active' => true],
            ['name' => 'Personal Loan',     'description' => 'General-purpose loan for personal financial needs.', 'default_interest_rate' => 7.00,  'max_term_days' => 180, 'is_active' => true],
            ['name' => 'Business Loan',     'description' => 'Capital assistance for small enterprises.',          'default_interest_rate' => 10.00, 'max_term_days' => 365, 'is_active' => true],
            ['name' => 'Salary Loan',       'description' => 'Short-term loan against monthly salary.',            'default_interest_rate' => 6.00,  'max_term_days' => 60,  'is_active' => true],
            ['name' => 'Agricultural Loan', 'description' => 'Support for farming and agricultural livelihoods.',  'default_interest_rate' => 8.00,  'max_term_days' => 365, 'is_active' => true],
        ] as $t) {
            LoanType::firstOrCreate(['name' => $t['name']], $t);
        }

        $emergency    = LoanType::where('name', 'Emergency Loan')->first();
        $personal     = LoanType::where('name', 'Personal Loan')->first();
        $business     = LoanType::where('name', 'Business Loan')->first();
        $salary       = LoanType::where('name', 'Salary Loan')->first();
        $agricultural = LoanType::where('name', 'Agricultural Loan')->first();

        // ── Borrowers ─────────────────────────────────────────────────
        $this->command->info('Seeding borrowers...');

        $krisha = Borrower::create([
            'name' => 'Krisha Cabactulan', 'address' => 'Zone 2, Sta. Ana',
            'phone' => '09500065006', 'email' => 'krisha@gmail.com', 'status' => 'Active',
            'notes' => 'Reliable borrower. Paid first loan on time.',
            'contact_person_name' => 'Anthonino Cabactulan', 'contact_person_phone' => '09600075004', 'contact_person_relationship' => 'Father',
        ]);

        $maria = Borrower::create([
            'name' => 'Maria Santos', 'address' => 'Purok 3, Sto. Niño, Sta. Ana',
            'phone' => '09171234567', 'email' => 'maria.santos@gmail.com', 'status' => 'Active',
            'notes' => null,
            'contact_person_name' => 'Jose Santos', 'contact_person_phone' => '09171234568', 'contact_person_relationship' => 'Husband',
        ]);

        $juan = Borrower::create([
            'name' => 'Juan dela Cruz', 'address' => 'Brgy. Poblacion, Sta. Ana',
            'phone' => '09281234567', 'email' => 'juan.delacruz@gmail.com', 'status' => 'Active',
            'notes' => null,
            'contact_person_name' => 'Elena dela Cruz', 'contact_person_phone' => '09281234568', 'contact_person_relationship' => 'Wife',
        ]);

        $ana = Borrower::create([
            'name' => 'Ana Reyes', 'address' => 'Block 2, San Pedro, Sta. Ana',
            'phone' => '09391234560', 'email' => 'ana.reyes@gmail.com', 'status' => 'Active',
            'notes' => null,
            'contact_person_name' => 'Pedro Reyes', 'contact_person_phone' => '09391234561', 'contact_person_relationship' => 'Father',
        ]);

        $roberto = Borrower::create([
            'name' => 'Roberto Mendoza', 'address' => 'Zone 1, Del Monte, Sta. Ana',
            'phone' => '09501234560', 'email' => null, 'status' => 'Active',
            'notes' => 'Regular borrower. Two completed loans.',
            'contact_person_name' => 'Linda Mendoza', 'contact_person_phone' => '09501234561', 'contact_person_relationship' => 'Wife',
        ]);

        $lorna = Borrower::create([
            'name' => 'Lorna Bautista', 'address' => 'Sitio Mabini, Sta. Ana',
            'phone' => '09611234560', 'email' => null, 'status' => 'Blacklisted',
            'notes' => 'Blacklisted: Failed to pay Emergency Loan. Unresponsive to collection follow-ups.',
            'contact_person_name' => 'Tony Bautista', 'contact_person_phone' => '09611234561', 'contact_person_relationship' => 'Husband',
        ]);

        $carlo = Borrower::create([
            'name' => 'Carlo Fernandez', 'address' => 'Brgy. San Jose, Sta. Ana',
            'phone' => '09721234560', 'email' => 'carlo.fernandez@gmail.com', 'status' => 'Active',
            'notes' => null,
            'contact_person_name' => 'Mila Fernandez', 'contact_person_phone' => '09721234561', 'contact_person_relationship' => 'Mother',
        ]);

        $jennifer = Borrower::create([
            'name' => 'Jennifer Castro', 'address' => 'Zone 4, Bagumbayan, Sta. Ana',
            'phone' => '09831234560', 'email' => 'jennifer.castro@gmail.com', 'status' => 'Active',
            'notes' => null,
            'contact_person_name' => 'Ramon Castro', 'contact_person_phone' => '09831234561', 'contact_person_relationship' => 'Father',
        ]);

        $mark = Borrower::create([
            'name' => 'Mark Navarro', 'address' => 'Purok 5, San Antonio, Sta. Ana',
            'phone' => '09941234560', 'email' => null, 'status' => 'Active',
            'notes' => null,
            'contact_person_name' => 'Rose Navarro', 'contact_person_phone' => '09941234561', 'contact_person_relationship' => 'Wife',
        ]);

        $elsa = Borrower::create([
            'name' => 'Elsa Villanueva', 'address' => 'Brgy. Calaocan, Sta. Ana',
            'phone' => '09151234560', 'email' => 'elsa.villanueva@gmail.com', 'status' => 'Active',
            'notes' => 'Agricultural borrower. Paid ahead of schedule.',
            'contact_person_name' => 'Oscar Villanueva', 'contact_person_phone' => '09151234561', 'contact_person_relationship' => 'Husband',
        ]);

        // ── Loans ─────────────────────────────────────────────────────
        $this->command->info('Seeding loans and payment schedules...');

        // ── L1: Krisha — Personal — PAID (3/3 installments paid) ─────
        // total_payable = 5000 * 1.07 = 5350.00
        // installments: 1783.33 / 1783.33 / 1783.34
        $this->loan($krisha, $personal, [
            'amount' => 5000, 'rate' => 7, 'term' => 3, 'term_unit' => 'months',
            'released' => '2026-02-18', 'due' => '2026-05-18', 'status' => 'Paid',
            'notes' => 'First loan. Fully settled on time.',
        ], [
            ['due' => '2026-03-18', 'due_amt' => 1783.33, 'paid' => 1783.33, 'pd' => '2026-03-15', 'rem' => 3566.67, 'penalty' => 0.00, 'status' => 'Paid'],
            ['due' => '2026-04-18', 'due_amt' => 1783.33, 'paid' => 1783.33, 'pd' => '2026-04-17', 'rem' => 1783.34, 'penalty' => 0.00, 'status' => 'Paid'],
            ['due' => '2026-05-18', 'due_amt' => 1783.34, 'paid' => 1783.34, 'pd' => '2026-05-16', 'rem' => 0.00,    'penalty' => 0.00, 'status' => 'Paid'],
        ]);

        // ── L2: Elsa — Agricultural — PAID (4/4 paid, early) ────────
        // total_payable = 12000 * 1.08 = 12960.00
        // installments: 3240.00 × 4
        $this->loan($elsa, $agricultural, [
            'amount' => 12000, 'rate' => 8, 'term' => 4, 'term_unit' => 'months',
            'released' => '2025-11-01', 'due' => '2026-03-01', 'status' => 'Paid',
            'notes' => 'Seasonal harvest loan. Paid ahead of schedule.',
        ], [
            ['due' => '2025-12-01', 'due_amt' => 3240.00, 'paid' => 3240.00, 'pd' => '2025-11-30', 'rem' => 9720.00, 'penalty' => 0.00, 'status' => 'Paid'],
            ['due' => '2026-01-01', 'due_amt' => 3240.00, 'paid' => 3240.00, 'pd' => '2026-01-02', 'rem' => 6480.00, 'penalty' => 0.00, 'status' => 'Paid'],
            ['due' => '2026-02-01', 'due_amt' => 3240.00, 'paid' => 3240.00, 'pd' => '2026-02-01', 'rem' => 3240.00, 'penalty' => 0.00, 'status' => 'Paid'],
            ['due' => '2026-03-01', 'due_amt' => 3240.00, 'paid' => 3240.00, 'pd' => '2026-02-28', 'rem' => 0.00,    'penalty' => 0.00, 'status' => 'Paid'],
        ]);

        // ── L3: Roberto (1st) — Salary — PAID (3/3 paid) ────────────
        // total_payable = 6000 * 1.06 = 6360.00
        // installments: 2120.00 × 3
        $this->loan($roberto, $salary, [
            'amount' => 6000, 'rate' => 6, 'term' => 3, 'term_unit' => 'months',
            'released' => '2025-12-15', 'due' => '2026-03-15', 'status' => 'Paid',
            'notes' => null,
        ], [
            ['due' => '2026-01-15', 'due_amt' => 2120.00, 'paid' => 2120.00, 'pd' => '2026-01-15', 'rem' => 4240.00, 'penalty' => 0.00, 'status' => 'Paid'],
            ['due' => '2026-02-15', 'due_amt' => 2120.00, 'paid' => 2120.00, 'pd' => '2026-02-15', 'rem' => 2120.00, 'penalty' => 0.00, 'status' => 'Paid'],
            ['due' => '2026-03-15', 'due_amt' => 2120.00, 'paid' => 2120.00, 'pd' => '2026-03-14', 'rem' => 0.00,    'penalty' => 0.00, 'status' => 'Paid'],
        ]);

        // ── L4: Juan — Business — APPROVED (4/6 paid, 2 remaining) ──
        // total_payable = 15000 * 1.10 = 16500.00
        // installments: 2750.00 × 6
        $this->loan($juan, $business, [
            'amount' => 15000, 'rate' => 10, 'term' => 6, 'term_unit' => 'months',
            'released' => '2026-01-15', 'due' => '2026-07-15', 'status' => 'Approved',
            'notes' => 'Business expansion capital.',
        ], [
            ['due' => '2026-02-15', 'due_amt' => 2750.00, 'paid' => 2750.00, 'pd' => '2026-02-14', 'rem' => 13750.00, 'penalty' => 0.00, 'status' => 'Paid'],
            ['due' => '2026-03-15', 'due_amt' => 2750.00, 'paid' => 2750.00, 'pd' => '2026-03-14', 'rem' => 11000.00, 'penalty' => 0.00, 'status' => 'Paid'],
            ['due' => '2026-04-15', 'due_amt' => 2750.00, 'paid' => 2750.00, 'pd' => '2026-04-15', 'rem' => 8250.00,  'penalty' => 0.00, 'status' => 'Paid'],
            ['due' => '2026-05-15', 'due_amt' => 2750.00, 'paid' => 2750.00, 'pd' => '2026-05-15', 'rem' => 5500.00,  'penalty' => 0.00, 'status' => 'Paid'],
            ['due' => '2026-06-15', 'due_amt' => 2750.00, 'paid' => 0.00,    'pd' => null,          'rem' => null,     'penalty' => 0.00, 'status' => 'Pending'],
            ['due' => '2026-07-15', 'due_amt' => 2750.00, 'paid' => 0.00,    'pd' => null,          'rem' => null,     'penalty' => 0.00, 'status' => 'Pending'],
        ]);

        // ── L5: Carlo — Business — APPROVED (3/6 paid, 3 remaining) ─
        // total_payable = 25000 * 1.10 = 27500.00
        // installments: 4583.33 × 5 + 4583.35 (last)
        $this->loan($carlo, $business, [
            'amount' => 25000, 'rate' => 10, 'term' => 6, 'term_unit' => 'months',
            'released' => '2026-02-01', 'due' => '2026-08-01', 'status' => 'Approved',
            'notes' => 'Working capital for sari-sari store inventory.',
        ], [
            ['due' => '2026-03-01', 'due_amt' => 4583.33, 'paid' => 4583.33, 'pd' => '2026-03-01', 'rem' => 22916.67, 'penalty' => 0.00, 'status' => 'Paid'],
            ['due' => '2026-04-01', 'due_amt' => 4583.33, 'paid' => 4583.33, 'pd' => '2026-04-01', 'rem' => 18333.34, 'penalty' => 0.00, 'status' => 'Paid'],
            ['due' => '2026-05-01', 'due_amt' => 4583.33, 'paid' => 4583.33, 'pd' => '2026-05-02', 'rem' => 13750.01, 'penalty' => 0.00, 'status' => 'Paid'],
            ['due' => '2026-06-01', 'due_amt' => 4583.33, 'paid' => 0.00,    'pd' => null,          'rem' => null,     'penalty' => 0.00, 'status' => 'Pending'],
            ['due' => '2026-07-01', 'due_amt' => 4583.33, 'paid' => 0.00,    'pd' => null,          'rem' => null,     'penalty' => 0.00, 'status' => 'Pending'],
            ['due' => '2026-08-01', 'due_amt' => 4583.35, 'paid' => 0.00,    'pd' => null,          'rem' => null,     'penalty' => 0.00, 'status' => 'Pending'],
        ]);

        // ── L6: Jennifer — Personal — APPROVED (0/4, just released) ─
        // total_payable = 8000 * 1.07 = 8560.00
        // installments: 2140.00 × 4
        $this->loan($jennifer, $personal, [
            'amount' => 8000, 'rate' => 7, 'term' => 4, 'term_unit' => 'months',
            'released' => '2026-04-20', 'due' => '2026-08-20', 'status' => 'Approved',
            'notes' => 'Home improvement loan.',
        ], [
            ['due' => '2026-05-20', 'due_amt' => 2140.00, 'paid' => 0.00, 'pd' => null, 'rem' => null, 'penalty' => 0.00, 'status' => 'Pending'],
            ['due' => '2026-06-20', 'due_amt' => 2140.00, 'paid' => 0.00, 'pd' => null, 'rem' => null, 'penalty' => 0.00, 'status' => 'Pending'],
            ['due' => '2026-07-20', 'due_amt' => 2140.00, 'paid' => 0.00, 'pd' => null, 'rem' => null, 'penalty' => 0.00, 'status' => 'Pending'],
            ['due' => '2026-08-20', 'due_amt' => 2140.00, 'paid' => 0.00, 'pd' => null, 'rem' => null, 'penalty' => 0.00, 'status' => 'Pending'],
        ]);

        // ── L7: Roberto (2nd) — Personal — APPROVED (1/3 paid) ──────
        // total_payable = 10000 * 1.07 = 10700.00
        // installments: 3566.66 / 3566.66 / 3566.68
        $this->loan($roberto, $personal, [
            'amount' => 10000, 'rate' => 7, 'term' => 3, 'term_unit' => 'months',
            'released' => '2026-03-20', 'due' => '2026-06-20', 'status' => 'Approved',
            'notes' => null,
        ], [
            ['due' => '2026-04-20', 'due_amt' => 3566.66, 'paid' => 3566.66, 'pd' => '2026-04-20', 'rem' => 7133.34, 'penalty' => 0.00, 'status' => 'Paid'],
            ['due' => '2026-05-20', 'due_amt' => 3566.66, 'paid' => 0.00,    'pd' => null,          'rem' => null,    'penalty' => 0.00, 'status' => 'Pending'],
            ['due' => '2026-06-20', 'due_amt' => 3566.68, 'paid' => 0.00,    'pd' => null,          'rem' => null,    'penalty' => 0.00, 'status' => 'Pending'],
        ]);

        // ── L8: Ana — Emergency — APPROVED (0/2, recently released) ─
        // total_payable = 2500 * 1.05 = 2625.00
        // installments: 1312.50 × 2
        $this->loan($ana, $emergency, [
            'amount' => 2500, 'rate' => 5, 'term' => 2, 'term_unit' => 'months',
            'released' => '2026-05-12', 'due' => '2026-07-12', 'status' => 'Approved',
            'notes' => 'Medical emergency assistance.',
        ], [
            ['due' => '2026-06-12', 'due_amt' => 1312.50, 'paid' => 0.00, 'pd' => null, 'rem' => null, 'penalty' => 0.00, 'status' => 'Pending'],
            ['due' => '2026-07-12', 'due_amt' => 1312.50, 'paid' => 0.00, 'pd' => null, 'rem' => null, 'penalty' => 0.00, 'status' => 'Pending'],
        ]);

        // ── L9: Maria — Personal — OVERDUE (2/3 paid, 1 overdue) ────
        // total_payable = 8000 * 1.07 = 8560.00
        // installments: 2853.33 / 2853.33 / 2853.34
        // 1st overdue penalty = 1 × 1% × 2853.34 = 28.53
        $this->loan($maria, $personal, [
            'amount' => 8000, 'rate' => 7, 'penalty_rate' => 1, 'term' => 3, 'term_unit' => 'months',
            'released' => '2026-01-10', 'due' => '2026-04-10', 'status' => 'Overdue',
            'notes' => null,
        ], [
            ['due' => '2026-02-10', 'due_amt' => 2853.33, 'paid' => 2853.33, 'pd' => '2026-02-09', 'rem' => 5706.67, 'penalty' => 0.00,  'status' => 'Paid'],
            ['due' => '2026-03-10', 'due_amt' => 2853.33, 'paid' => 2853.33, 'pd' => '2026-03-10', 'rem' => 2853.34, 'penalty' => 0.00,  'status' => 'Paid'],
            ['due' => '2026-04-10', 'due_amt' => 2853.34, 'paid' => 0.00,    'pd' => null,          'rem' => null,    'penalty' => 285.33, 'status' => 'Overdue'],
        ]);

        // ── L10: Lorna — Emergency — OVERDUE (0/3, all overdue) ─────
        // total_payable = 5000 * 1.05 = 5250.00
        // installments: 1750.00 × 3
        // penalties: 1×1%×1750=17.50, 2×1%×1750=35.00, 3×1%×1750=52.50
        $this->loan($lorna, $emergency, [
            'amount' => 5000, 'rate' => 5, 'penalty_rate' => 1, 'term' => 3, 'term_unit' => 'months',
            'released' => '2025-11-01', 'due' => '2026-02-01', 'status' => 'Overdue',
            'notes' => 'Defaulted. Borrower unresponsive to follow-ups.',
        ], [
            ['due' => '2025-12-01', 'due_amt' => 1750.00, 'paid' => 0.00, 'pd' => null, 'rem' => null, 'penalty' => 175.00, 'status' => 'Overdue'],
            ['due' => '2026-01-01', 'due_amt' => 1750.00, 'paid' => 0.00, 'pd' => null, 'rem' => null, 'penalty' => 350.00, 'status' => 'Overdue'],
            ['due' => '2026-02-01', 'due_amt' => 1750.00, 'paid' => 0.00, 'pd' => null, 'rem' => null, 'penalty' => 525.00, 'status' => 'Overdue'],
        ]);

        // ── L11: Mark — Salary — PENDING (application, no schedule) ─
        // total_payable = 4000 * 1.06 = 4240.00
        $this->loan($mark, $salary, [
            'amount' => 4000, 'rate' => 6, 'term' => 2, 'term_unit' => 'months',
            'released' => '2026-05-19', 'due' => '2026-07-19', 'status' => 'Pending',
            'notes' => 'Application submitted. Awaiting approval.',
        ], []);

        $this->command->info('');
        $this->command->info('Demo data seeded successfully!');
        $this->command->table(
            ['Entity', 'Count', 'Details'],
            [
                ['Loan Types',    \App\Models\LoanType::count(),   'Emergency, Personal, Business, Salary, Agricultural'],
                ['Borrowers',     \App\Models\Borrower::count(),   '9 Active, 1 Blacklisted'],
                ['Loans',         \App\Models\Loan::count(),       '3 Paid · 5 Approved · 2 Overdue · 1 Pending'],
                ['Installments',  \App\Models\Payment::count(),    '18 Paid · 14 Pending · 4 Overdue'],
            ]
        );
        $this->command->info('');
        $this->command->line('  Login: admin@quicklend.com / admin123');
        $this->command->info('');
    }

    private function loan(Borrower $borrower, LoanType $type, array $data, array $installments): void
    {
        $loan = Loan::create([
            'borrower_id'   => $borrower->id,
            'loan_type_id'  => $type->id,
            'amount'        => $data['amount'],
            'interest_rate' => $data['rate'],
            'penalty_rate'  => $data['penalty_rate'] ?? 0,
            'term'          => $data['term'],
            'term_unit'     => $data['term_unit'],
            'date_released' => $data['released'],
            'due_date'      => $data['due'],
            'total_payable' => round($data['amount'] * (1 + $data['rate'] / 100), 2),
            'status'        => $data['status'],
            'notes'         => $data['notes'],
        ]);

        foreach ($installments as $i => $inst) {
            Payment::create([
                'loan_id'            => $loan->id,
                'installment_number' => $i + 1,
                'due_date'           => $inst['due'],
                'amount_due'         => $inst['due_amt'],
                'amount_paid'        => $inst['paid'],
                'payment_date'       => $inst['pd'],
                'remaining_balance'  => $inst['rem'],
                'penalty'            => $inst['penalty'],
                'status'             => $inst['status'],
                'notes'              => null,
            ]);
        }
    }
}
