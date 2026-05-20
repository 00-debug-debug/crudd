<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LoanType extends Model
{
    protected $fillable = ['name', 'description', 'default_interest_rate', 'max_term_days', 'is_active'];

    protected $casts = ['is_active' => 'boolean', 'default_interest_rate' => 'decimal:2'];

    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }
}
