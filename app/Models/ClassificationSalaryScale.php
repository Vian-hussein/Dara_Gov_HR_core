<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClassificationSalaryScale extends Model
{
    use HasFactory;

    protected $fillable = [];

    /**
     * Get the classification for this salary scale
     */
    public function classification(): BelongsTo
    {
        return $this->belongsTo(Classification::class);
    }

    // Note: Add additional fields when table structure is defined
}


