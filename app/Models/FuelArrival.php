<?php

namespace App\Models;

use App\Enums\PaymentType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FuelArrival extends Model
{
    protected $fillable = [
        'date',
        'service_id',
        'quantity_kg',
        'volume_liters',
        'total_price',
        'transport_expenses',
        'payment_type',
        'price_per_liter_cashless',
        'price_per_liter_cash',
    ];

    protected $appends = [
        'density',
        //        'price_per_liter'
    ];

    protected function casts(): array
    {
        return [
            'date' => 'datetime',
            'quantity_kg' => 'decimal:3',
            'volume_liters' => 'decimal:3',
            'density' => 'decimal:4',
            'price_per_liter_cashless' => 'decimal:2',
            'price_per_liter_cash' => 'decimal:2',
            'total_price' => 'decimal:2',
            'transport_expenses' => 'decimal:2',
            'payment_type' => PaymentType::class,
        ];
    }

    public function getDensityAttribute(): float
    {
        return round($this->quantity_kg / $this->volume_liters, 4);
    }
    //    public function getPricePerLiterAttribute(): float
    //    {
    //        return round($this->total_price / $this->volume_liters, 2);
    //    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }
}
