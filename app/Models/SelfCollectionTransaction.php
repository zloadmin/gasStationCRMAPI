<?php

namespace App\Models;

use App\Enums\PaymentType;

use Illuminate\Database\Eloquent\Builder;

class SelfCollectionTransaction extends Transaction
{
    protected $table = 'transactions';
    /**
     * Get all transactions eligible for self-collection.
     */
    public function newQuery() : Builder
    {
        return parent::newQuery()
            ->where('type', 'payment_cash')
            ->where('printed', true);
    }
}
