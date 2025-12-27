<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DepartmentType extends Model
{
    use HasFactory;

    protected $table = 'department_types';

    protected $fillable = [
        'name_ar',
        'name_en',
        'code',
        'hierarchy_level',
        'parent_type_id',
        'description',
        'is_active'
    ];

    protected $casts = [
        'hierarchy_level' => 'integer',
        'is_active' => 'boolean',
    ];

    /**
     * Get the parent department type
     */
    public function parentType(): BelongsTo
    {
        return $this->belongsTo(DepartmentType::class, 'parent_type_id');
    }

    /**
     * Get child department types
     */
    public function childTypes(): HasMany
    {
        return $this->hasMany(DepartmentType::class, 'parent_type_id');
    }

    /**
     * Departments that belong to this type.
     */
    public function departments(): HasMany
    {
        return $this->hasMany(Department::class, 'department_type_id');
    }

    /**
     * Scope: Get only active types
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope: Get root types (no parent)
     */
    public function scopeRoot($query)
    {
        return $query->whereNull('parent_type_id');
    }

    /**
     * Scope: Get by hierarchy level
     */
    public function scopeByLevel($query, int $level)
    {
        return $query->where('hierarchy_level', $level);
    }

    /**
     * Helpful string representation when debugging.
     */
    public function __toString()
    {
        return $this->name_ar ?? $this->name_en ?? "Department Type";
    }
}
