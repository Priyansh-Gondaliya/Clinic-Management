<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'visit_id',
        'total_charge',
        'amount_paid',
        'payment_method',
        'is_paid'
    ];

    protected $casts = [
        'is_paid' => 'boolean',
        'total_charge' => 'decimal:2',
        'amount_paid' => 'decimal:2',
    ];

    /**
     * Get the visit associated with the payment
     */
    public function visit(): BelongsTo
    {
        return $this->belongsTo(Visit::class);
    }

    /**
     * Get the remaining balance
     */
    public function getRemainingBalance(): float
    {
        return $this->total_charge - $this->amount_paid;
    }

    /**
     * Check if payment is complete
     */
    public function isComplete(): bool
    {
        return $this->amount_paid >= $this->total_charge;
    }

    /**
     * Boot the model
     */
    protected static function boot()
    {
        parent::boot();

        // Automatically update is_paid status when amount is paid in full
        static::saving(function ($payment) {
            $payment->is_paid = $payment->isComplete();
        });
    }
}