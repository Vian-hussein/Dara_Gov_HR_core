<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DisciplinaryAction extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'type',
        'incident_date',
        'description',
        'violation_code',
        'fine_amount',
        'suspension_days',
        'decision_number',
        'issued_by',
        'status',
    ];

    protected $casts = [
        'incident_date' => 'date',
        'fine_amount' => 'decimal:2',
        'suspension_days' => 'integer',
    ];

    /**
     * Get the employee that this disciplinary action belongs to
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * Get the user who issued this disciplinary action
     */
    public function issuer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'issued_by');
    }

    /**
     * Scope: Get only active disciplinary actions
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope: Get disciplinary actions by type
     */
    public function scopeByType($query, string $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope: Get disciplinary actions for an employee
     */
    public function scopeForEmployee($query, int $employeeId)
    {
        return $query->where('employee_id', $employeeId);
    }
}
