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
        'price_per_liter',
        'payment_type',
        'transportation_costs',
    ];

    protected $appends = [
        'density',
    ];
//    /**
//     * The "booted" method of the model.
//     *
//     * @return void
//     */
//    protected static function booted()
//    {
//        static::creating(function (self $fuelArrival) {
//            $fuelArrival->setPricePerLiter();
//        });
//        static::updating(function (self $fuelArrival) {
//            $fuelArrival->setPricePerLiter();
//        });
//    }

    protected function casts(): array
    {
        return [
            'date' => 'datetime',
            'quantity_kg' => 'decimal:3',
            'volume_liters' => 'decimal:3',
            'density' => 'decimal:4',
            'total_price' => 'decimal:2',
            'transport_expenses' => 'decimal:2',
            'price_per_liter' => 'decimal:2',
            'payment_type' => PaymentType::class,
            'transportation_costs' => 'decimal:2',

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

    public function setPricePerLiter(): void
    {
        $this->price_per_liter = ($this->total_price + $this->transportation_costs) / $this->volume_liters;
    }
}
