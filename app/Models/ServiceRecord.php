<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ServiceRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'service_id',
        'office_id',
        'employee_id',
        'client_name',
        'request_date',
        'completion_date',
        'status',
        'processing_time_days',
        'feedback_score',
        'notes',
    ];

    protected $casts = [
        'request_date' => 'date',
        'completion_date' => 'date',
        'processing_time_days' => 'integer',
        'feedback_score' => 'integer',
    ];

    /**
     * Get the service for this record
     */
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    /**
     * Get the office for this record
     */
    public function office(): BelongsTo
    {
        return $this->belongsTo(Office::class);
    }

    /**
     * Get the employee who handled this record
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * Get all ratings for this service record
     */
    public function ratings(): HasMany
    {
        return $this->hasMany(Rating::class);
    }
}


