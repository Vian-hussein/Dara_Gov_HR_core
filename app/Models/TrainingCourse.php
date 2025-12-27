<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrainingCourse extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'title',
        'institution',
        'start_date',
        'end_date',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    /**
     * Get the employee that owns this training course
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
}


