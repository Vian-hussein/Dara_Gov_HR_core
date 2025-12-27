<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Address extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'country',
        'city',
        'street',
        'postal_code',
        'additional_info',
        'type',
    ];

    /**
     * Get the employee that owns this address
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
}


