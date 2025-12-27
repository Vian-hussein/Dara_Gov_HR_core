<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class EmployeeDocument extends Model implements HasMedia
{
    use HasFactory , InteractsWithMedia;

    protected $fillable = [
        'employee_id',
        'type',
        'title',
        'document_number',
        'issue_date',
        'expiry_date',
        'file_path',
        'file_type',
        'requires_renewal',
        'uploaded_by',
    ];

    protected $casts = [
        'issue_date' => 'date',
        'expiry_date' => 'date',
        'requires_renewal' => 'boolean',
    ];
    /**
     * media collection
     */
    public function registerMediaCollections() : void
    {
        $this->addMediaCollection('documents')
        ->singleFile();
    }
    /**
     * Get URL
     */
    public function getFileUrlAttribute() : ?string
    {
        return $this->getFirstMediaUrl('documents') ?: null;
    }
    /**
     * Get the employee that owns this document
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * Get the user who uploaded this document
     */
    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    /**
     * Scope: Get documents by type
     */
    public function scopeByType($query, string $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope: Get documents for an employee
     */
    public function scopeForEmployee($query, int $employeeId)
    {
        return $query->where('employee_id', $employeeId);
    }

    /**
     * Scope: Get documents that require renewal
     */
    public function scopeRequiringRenewal($query)
    {
        return $query->where('requires_renewal', true);
    }

    /**
     * Scope: Get expired documents
     */
    public function scopeExpired($query)
    {
        return $query->whereNotNull('expiry_date')
            ->where('expiry_date', '<', now());
    }

    /**
     * Scope: Get documents expiring soon (within specified days)
     */
    public function scopeExpiringSoon($query, int $days = 30)
    {
        return $query->whereNotNull('expiry_date')
            ->where('expiry_date', '>=', now())
            ->where('expiry_date', '<=', now()->addDays($days));
    }

    /**
     * Check if document is expired
     */
    public function isExpired(): bool
    {
        return $this->expiry_date && $this->expiry_date->isPast();
    }

    /**
     * Check if document is expiring soon
     */
    public function isExpiringSoon(int $days = 30): bool
    {
        if (!$this->expiry_date) {
            return false;
        }

        return $this->expiry_date->isFuture() 
            && $this->expiry_date->diffInDays(now()) <= $days;
    }
}
