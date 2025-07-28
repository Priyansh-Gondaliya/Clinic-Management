<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Treatment extends Model
{
    use HasFactory;

    protected $fillable = [
        'visit_id',
        'medicine_id',
        'quantity_given',
        'dosage',
        'duration_days',
        'type_of_treatment',
        'treatment_notes'
    ];

    /**
     * Get the visit that owns the treatment
     */
    public function visit(): BelongsTo
    {
        return $this->belongsTo(Visit::class);
    }

    /**
     * Get the medicine used in the treatment
     */
    public function medicine(): BelongsTo
    {
        return $this->belongsTo(Medicine::class);
    }

    /**
     * Boot the model
     */
    protected static function boot()
    {
        parent::boot();

        // Automatically reduce medicine stock when treatment is created
        static::created(function ($treatment) {
            $treatment->medicine->reduceStock($treatment->quantity_given);
        });
    }
}