<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkSchedule extends Model
{
    use HasFactory;

    protected $fillable = [];

    /**
     * Get the employee for this work schedule
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    // Note: Add additional fields and relationships when table structure is defined
}


