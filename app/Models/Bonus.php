<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Bonus extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'amount',
        'explanation',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
    ];

    /**
     * Get all employees with this bonus (many-to-many)
     */
    public function employees(): BelongsToMany
    {
        return $this->belongsToMany(Employee::class, 'bonus_employee')
            ->withPivot('reason', 'issued_by', 'document_number', 'document_type', 'issuance_date', 'take_effect_date')
            ->withTimestamps();
    }
}


