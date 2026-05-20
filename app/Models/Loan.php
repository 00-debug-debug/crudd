<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class Loan extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'borrower_id', 'loan_type_id', 'amount', 'interest_rate', 'penalty_rate',
        'term', 'term_unit', 'date_released', 'due_date', 'total_payable', 'status', 'notes'
    ];

    protected $casts = [
        'date_released' => 'date',
        'due_date'      => 'date',
        'amount'        => 'decimal:2',
        'interest_rate' => 'decimal:2',
        'penalty_rate'  => 'decimal:2',
        'total_payable' => 'decimal:2',
    ];

    public function borrower(): BelongsTo
    {
        return $this->belongsTo(Borrower::class);
    }

    public function loanType(): BelongsTo
    {
        return $this->belongsTo(LoanType::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function getTotalPaidAttribute(): float
    {
        return (float) $this->payments()->sum('amount_paid');
    }

    public function getRemainingBalanceAttribute(): float
    {
        return max(0, (float) $this->total_payable - $this->total_paid);
    }

    public function checkAndUpdateOverdue(): void
    {
        if (in_array($this->status, ['Approved']) && $this->due_date < Carbon::today()) {
            $this->update(['status' => 'Overdue']);
        }
    }

    public function generatePaymentSchedule(): void
    {
        // Only remove unpaid installments so paid ones are never touched
        $this->payments()->whereIn('status', ['Pending', 'Overdue'])->delete();

        $term      = (int) $this->term;
        $total     = (float) $this->total_payable;
        $base      = floor(($total / $term) * 100) / 100;
        $last      = round($total - ($base * ($term - 1)), 2);
        $start     = Carbon::parse($this->date_released);

        for ($i = 1; $i <= $term; $i++) {
            $dueDate = match ($this->term_unit) {
                'days'   => $start->copy()->addDays($i),
                'weeks'  => $start->copy()->addWeeks($i),
                default  => $start->copy()->addMonths($i),
            };

            Payment::create([
                'loan_id'            => $this->id,
                'installment_number' => $i,
                'due_date'           => $dueDate,
                'amount_due'         => $i === $term ? $last : $base,
                'amount_paid'        => 0,
                'payment_date'       => null,
                'remaining_balance'  => null,
                'penalty'            => 0,
                'status'             => 'Pending',
            ]);
        }
    }
}
