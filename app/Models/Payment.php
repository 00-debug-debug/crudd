<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = [
        'loan_id', 'installment_number', 'due_date', 'amount_due',
        'amount_paid', 'payment_date', 'remaining_balance', 'penalty', 'status', 'notes',
    ];

    protected $casts = [
        'due_date'          => 'date',
        'payment_date'      => 'date',
        'amount_due'        => 'decimal:2',
        'amount_paid'       => 'decimal:2',
        'remaining_balance' => 'decimal:2',
        'penalty'           => 'decimal:2',
    ];

    public function loan(): BelongsTo
    {
        return $this->belongsTo(Loan::class);
    }
}
