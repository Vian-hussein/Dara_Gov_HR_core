<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Deduction extends Model
{
    use HasFactory;

    protected $fillable = [];

    /**
     * Get all employees with this deduction (many-to-many)
     */
    public function employees(): BelongsToMany
    {
        return $this->belongsToMany(Employee::class, 'deduction_employee')
            ->withPivot('amount', 'is_active')
            ->withTimestamps();
    }

    // Note: Add additional fields when table structure is defined
}


