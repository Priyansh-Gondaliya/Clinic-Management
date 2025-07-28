<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Patient extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'age',
        'gender',
        'address',
        'contact',
        'is_paid',
        'is_regular'
    ];

    protected $casts = [
        'is_paid' => 'boolean',
        'is_regular' => 'boolean',
    ];

    /**
     * Get all visits for the patient
     */
    public function visits(): HasMany
    {
        return $this->hasMany(Visit::class);
    }

    /**
     * Get the total unpaid amount for this patient
     */
    public function getTotalUnpaidAmount(): float
    {
        return $this->visits()
            ->whereHas('payment', function ($query) {
                $query->where('is_paid', false);
            })
            ->sum('total_charge');
    }
}