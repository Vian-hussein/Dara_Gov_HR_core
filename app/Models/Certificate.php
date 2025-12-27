<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Certificate extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'education_level',
    ];

    /**
     * Get all employees with this certificate (many-to-many)
     */
    public function employees(): BelongsToMany
    {
        return $this->belongsToMany(Employee::class, 'certificate_employee')
            ->withPivot('obtained_date', 'institution', 'expiry_date', 'scope')
            ->withTimestamps();
    }

    /**
     * Get all classifications linked to this certificate (many-to-many)
     */
    public function classifications(): BelongsToMany
    {
        return $this->belongsToMany(Classification::class, 'certificate_classification')
            ->withTimestamps();
    }
}


