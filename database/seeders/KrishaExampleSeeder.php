<?php

namespace Database\Seeders;

use App\Models\Borrower;
use App\Models\Loan;
use App\Models\LoanType;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class KrishaExampleSeeder extends Seeder
{
    public function run(): void
    {
        $loanType = LoanType::where('name', 'Personal Loan')->first();

        $borrower = Borrower::firstOrCreate(
            ['email' => 'krisha@gmail.com'],
            [
                'name'                        => 'Krisha Cabactulan',
                'phone'                       => '09500065006',
                'address'                     => 'Zone 2, Sta. Ana',
                'status'                      => 'Active',
                'contact_person_name'         => 'Anthonino Cabactulan',
                'contact_person_phone'        => '09600075004',
                'contact_person_relationship' => 'Father',
            ]
        );

        // ₱5,000 @ 7% interest, 3 monthly installments, released Feb 18 2026
        $released    = Carbon::parse('2026-02-18');
        $amount      = 5000.00;
        $rate        = 7.00;
        $penalty_rate = 0.00;
        $term        = 3;
        $termUnit    = 'months';
        $totalPayable = round($amount * (1 + $rate / 100), 2); // 5350.00
        $dueDate     = $released->copy()->addMonths($term);    // 2026-05-18

        $loan = Loan::create([
            'borrower_id'  => $borrower->id,
            'loan_type_id' => $loanType?->id ?? 1,
            'amount'       => $amount,
            'interest_rate'=> $rate,
            'penalty_rate' => $penalty_rate,
            'term'         => $term,
            'term_unit'    => $termUnit,
            'date_released'=> $released,
            'due_date'     => $dueDate,
            'total_payable'=> $totalPayable,
            'status'       => 'Paid',
            'notes'        => 'Fully settled on time.',
        ]);

        // Build installment schedule: base = floor(5350/3, 2) = 1783.33, last = 1783.34
        $base = floor(($totalPayable / $term) * 100) / 100;
        $last = round($totalPayable - ($base * ($term - 1)), 2);

        $installments = [
            [
                'number'       => 1,
                'due_date'     => $released->copy()->addMonths(1), // Mar 18
                'amount_due'   => $base,
                'amount_paid'  => $base,
                'payment_date' => Carbon::parse('2026-03-15'),
                'remaining'    => 0.00,
            ],
            [
                'number'       => 2,
                'due_date'     => $released->copy()->addMonths(2), // Apr 18
                'amount_due'   => $base,
                'amount_paid'  => $base,
                'payment_date' => Carbon::parse('2026-04-17'),
                'remaining'    => 0.00,
            ],
            [
                'number'       => 3,
                'due_date'     => $released->copy()->addMonths(3), // May 18
                'amount_due'   => $last,
                'amount_paid'  => $last,
                'payment_date' => Carbon::parse('2026-05-16'),
                'remaining'    => 0.00,
            ],
        ];

        foreach ($installments as $inst) {
            Payment::create([
                'loan_id'            => $loan->id,
                'installment_number' => $inst['number'],
                'due_date'           => $inst['due_date'],
                'amount_due'         => $inst['amount_due'],
                'amount_paid'        => $inst['amount_paid'],
                'payment_date'       => $inst['payment_date'],
                'remaining_balance'  => $inst['remaining'],
                'penalty'            => 0,
                'status'             => 'Paid',
                'notes'              => null,
            ]);
        }
    }
}
