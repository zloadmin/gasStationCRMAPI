<?php

namespace App\Models;

use App\Enums\PaymentType;
use Database\Factories\FiscalizationFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fiscalization extends Model
{
    /** @use HasFactory<FiscalizationFactory> */
    use HasFactory;

    protected $fillable = [
        'amount',
        'type',
        'date',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'type' => PaymentType::class,
            'date' => 'datetime',
        ];
    }
}
