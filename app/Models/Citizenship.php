<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Citizenship extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'country',
    ];

    /**
     * Get all employees with this citizenship (many-to-many)
     */
    public function employees(): BelongsToMany
    {
        return $this->belongsToMany(Employee::class, 'citizenship_employee')
            ->withPivot('type', 'acquisition_date', 'passport_number')
            ->withTimestamps();
    }
}


