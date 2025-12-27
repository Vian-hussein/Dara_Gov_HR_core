<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CareerEvent extends Model
{
    use HasFactory;

    protected $fillable = [];

    /**
     * Get the employee for this career event
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    // Note: Add additional fields when table structure is defined
    // This model likely uses polymorphic relationships for source_table and source_id
}


