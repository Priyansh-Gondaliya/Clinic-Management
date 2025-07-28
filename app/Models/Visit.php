<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Visit extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'visit_date',
        'illness_description',
        'is_homeopathy',
        'is_phlebotomy',
        'is_injected_bottle',
        'bottle_duration_days'
    ];

    protected $casts = [
        'visit_date' => 'date',
        'is_homeopathy' => 'boolean',
        'is_phlebotomy' => 'boolean',
        'is_injected_bottle' => 'boolean',
    ];

    /**
     * Get the patient that owns the visit
     */
    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    /**
     * Get all treatments for the visit
     */
    public function treatments(): HasMany
    {
        return $this->hasMany(Treatment::class);
    }

    /**
     * Get the payment associated with the visit
     */
    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }
    
    /**
     * Get all payments for the visit
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }
}