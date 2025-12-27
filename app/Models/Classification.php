<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Classification extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'parent_id',
        'name',
        'code',
        'hierarchy_level',
        'base_salary',
        'is_active',
        'legal_document_number',
        'legal_document_type',
        'legal_issuance_date',
        'effective_date',
        'legal_source_url',
        'description',
    ];

    protected $casts = [
        'base_salary' => 'decimal:2',
        'hierarchy_level' => 'integer',
        'is_active' => 'boolean',
        'legal_issuance_date' => 'date',
        'effective_date' => 'date',
    ];

    /**
     * Get all employees with this classification (many-to-many)
     */
    public function employees(): BelongsToMany
    {
        return $this->belongsToMany(Employee::class, 'classification_employee')
            ->withPivot('assigned_date', 'document_number', 'issuance_date', 'certificate_id')
            ->withTimestamps();
    }

    /**
     * Get all certificates linked to this classification (many-to-many)
     */
    public function certificates(): BelongsToMany
    {
        return $this->belongsToMany(Certificate::class, 'certificate_classification')
            ->withTimestamps();
    }

    /**
     * Get all changes related to this classification
     */
    public function changes(): HasMany
    {
        return $this->hasMany(Change::class);
    }

    /**
     * Get all salaries with this classification
     */
    public function salaries(): HasMany
    {
        return $this->hasMany(EmployeeSalary::class);
    }

    /**
     * Get all salary scales for this classification
     */
    public function salaryScales(): HasMany
    {
        return $this->hasMany(ClassificationSalaryScale::class);
    }

    /**
     * Get parent classification (for hierarchy)
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Classification::class, 'parent_id');
    }

    /**
     * Get child classifications (sub-classifications)
     */
    public function children(): HasMany
    {
        return $this->hasMany(Classification::class, 'parent_id');
    }

    /**
     * Get all descendants recursively
     */
    public function descendants()
    {
        return $this->children()->with('descendants');
    }

    /**
     * Get all ancestors recursively
     */
    public function ancestors()
    {
        return $this->parent()->with('ancestors');
    }

    /**
     * Scope to get only active classifications
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to get root classifications (no parent)
     */
    public function scopeRoot($query)
    {
        return $query->whereNull('parent_id');
    }

    /**
     * Scope to get classifications by hierarchy level
     */
    public function scopeByLevel($query, $level)
    {
        return $query->where('hierarchy_level', $level);
    }
}


