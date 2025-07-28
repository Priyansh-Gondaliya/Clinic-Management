<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Medicine extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'stock_quantity',
        'ordered_date',
        'expiry_date',
        'supplier_name'
    ];

    protected $casts = [
        'ordered_date' => 'date',
        'expiry_date' => 'date',
    ];

    /**
     * Get all treatments using this medicine
     */
    public function treatments(): HasMany
    {
        return $this->hasMany(Treatment::class);
    }

    /**
     * Check if medicine stock is low
     */
    public function isLowStock(): bool
    {
        return $this->stock_quantity < 5;
    }

    /**
     * Check if medicine is expired
     */
    public function isExpired(): bool
    {
        return $this->expiry_date->isPast();
    }

    /**
     * Reduce stock quantity
     */
    public function reduceStock(int $quantity): void
    {
        if ($this->stock_quantity >= $quantity) {
            $this->decrement('stock_quantity', $quantity);
        }
    }
}