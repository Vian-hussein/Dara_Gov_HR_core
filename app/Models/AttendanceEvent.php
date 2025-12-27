<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AttendanceEvent extends Model
{
    use HasFactory;

    protected $fillable = [
        'email',
        'type',
        'occurred_at',
        'source',
        'device_id',
        'ip_address',
        'is_manual',
        'created_by',
    ];

    protected $casts = [
        'occurred_at' => 'datetime',
        'is_manual' => 'boolean',
    ];

    /**
     * Get the employee for this attendance event
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'email', 'email');
    }

    /**
     * Get the user who created this attendance event (if manual)
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
