<?php

namespace App\Observers;


use App\Jobs\SynchronizeFuelArrivals;
use App\Models\FuelArrival;

class FuelArrivalObserver
{
    public function creating(FuelArrival $fuelArrival): void
    {
        $fuelArrival->setPricePerLiter();
    }
    public function created(FuelArrival $fuelArrival): void
    {
        SynchronizeFuelArrivals::dispatch();
    }

    public function updating(FuelArrival $fuelArrival): void
    {
        $fuelArrival->setPricePerLiter();
    }
    public function updated(FuelArrival $fuelArrival): void
    {
        SynchronizeFuelArrivals::dispatch();
    }

    public function deleted(FuelArrival $fuelArrival): void
    {
        SynchronizeFuelArrivals::dispatch();
    }
}
