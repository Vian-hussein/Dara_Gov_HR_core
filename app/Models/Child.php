<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Child extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'employee_id',
        'spouse_id',
        'name',
        'national_id',
        'birth_date',
        'gender',
        'is_dependent',
        'education_level',
    ];

    protected $casts = [
        'birth_date' => 'date',
        'is_dependent' => 'boolean',
    ];

    /**
     * Get the employee that owns this child
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * Get the spouse (if any) for this child
     */
    public function spouse(): BelongsTo
    {
        return $this->belongsTo(Spouse::class);
    }
}


