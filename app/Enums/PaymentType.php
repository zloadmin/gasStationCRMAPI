<?php

namespace App\Enums;

use App\Enums\Traits\HasValues;

enum PaymentType: string
{
    use HasValues;

    case Cash = 'cash';
    case Cashless = 'cashless';
}
