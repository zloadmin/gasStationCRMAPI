<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SelfCollection extends Model
{
    protected $fillable = [
        'date',
        'amount',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'datetime',
            'amount' => 'decimal:2',
        ];
    }
}
