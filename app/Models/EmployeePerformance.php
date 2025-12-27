<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmployeePerformance extends Model
{
    use HasFactory;

    protected $table = 'employee_performance';

    protected $fillable = [
        'employee_id',
        'month',
        'total_services_completed',
        'average_completion_time',
        'average_feedback_score',
        'bonus_earned',
        'remarks',
    ];

    protected $casts = [
        'total_services_completed' => 'integer',
        'average_completion_time' => 'decimal:2',
        'average_feedback_score' => 'decimal:2',
        'bonus_earned' => 'decimal:2',
    ];

    /**
     * Get the employee for this performance record
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
}


