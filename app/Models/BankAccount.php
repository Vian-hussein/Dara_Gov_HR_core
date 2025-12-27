<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BankAccount extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'bank_name',
        'account_number',
        'iban',
        'payment_method',
    ];

    /**
     * Get the employee that owns this bank account
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
}


