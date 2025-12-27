<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Spouse extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'employee_id',
        'name',
        'national_id',
        'birth_date',
        'marriage_date',
        'occupation',
    ];

    protected $casts = [
        'birth_date' => 'date',
        'marriage_date' => 'date',
    ];

    /**
     * Get the employee that owns this spouse
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * Get all children for this spouse
     */
    public function children(): HasMany
    {
        return $this->hasMany(Child::class);
    }
}


