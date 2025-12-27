<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Change extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'type',
        'name',
        'description',
        'document_type',
        'document_number',
        'issuance_date',
        'take_effect_date',
        'classification_id',
        'department_id',
        'position_id',
        'salary_modification',
        'new_salary_base',
        'effective_globally',
        'issued_by',
        'notes',
    ];

    protected $casts = [
        'issuance_date' => 'date',
        'take_effect_date' => 'date',
        'salary_modification' => 'boolean',
        'new_salary_base' => 'decimal:2',
        'effective_globally' => 'boolean',
    ];

    /**
     * Get the classification for this change
     */
    public function classification(): BelongsTo
    {
        return $this->belongsTo(Classification::class);
    }

    /**
     * Get the department for this change
     */
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * Get the position for this change
     */
    public function position(): BelongsTo
    {
        return $this->belongsTo(Position::class);
    }

    /**
     * Get all employees affected by this change (many-to-many)
     */
    public function employees(): BelongsToMany
    {
        return $this->belongsToMany(Employee::class, 'change_employee')
            ->withPivot('from_salary_value', 'to_salary_value', 'document_type', 'document_number', 'issuance_date', 'take_place_date')
            ->withTimestamps();
    }
}


