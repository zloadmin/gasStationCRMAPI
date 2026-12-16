<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SelfCollectionTransactionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'  => $this->id,
            'tid' => $this->tid,
//
//            'fuel_arrival_id' => $this->fuel_arrival_id,
//            'fuel_arrival_price_per_liter'      => $this->fuel_arrival_price_per_liter,
//            'station_id'      => $this->station_id,
//            'station_name'    => $this->station_name,
//            'type' => $this->type,
            'price'          => $this->price,
//            'inserted'       => $this->inserted,
//            'dispensed'      => $this->dispensed,
//            'price_returned' => $this->price_returned,
//            'discount'       => $this->discount,
//            'currency'       => $this->currency,
//            'service_price'    => $this->service_price,
//            'amount'           => $this->amount,
//            'amount_dispensed' => $this->amount_dispensed,
//            'printed'     => $this->printed,
//            'sync'        => $this->sync,
//            'no_troubles' => $this->no_troubles,
//            'approved'    => $this->approved,
            'remote_created_at' => $this->remote_created_at,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
