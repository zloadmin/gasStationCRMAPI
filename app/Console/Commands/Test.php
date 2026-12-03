<?php

namespace App\Console\Commands;

use App\Http\Resources\TransactionResource;
use App\Jobs\SynchronizeFuelArrivals;
use App\Models\Transaction;
use App\Models\User;
use App\Services\Usrbb\UsrbbClient;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('t')]
#[Description('Test some code')]
class Test extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(UsrbbClient $client) : void
    {
//        User::create([
//            'email'    => 'admin@admin.com',
//            'password' => bcrypt('admin@admin.com'),
//            'name'     => 'Администратор',
//        ]);
//        $transaction = Transaction::find(7144858);
//        dd($transaction->fuel_arrival_id, $transaction->first()->fuelArrival);

//        $response = TransactionResource::collection(
//            $transactions
//                ->orderByDesc('remote_created_at')
//                ->paginate($filters['per_page'] ?? 20)
//        );
//        dd($response);

        SynchronizeFuelArrivals::dispatchSync();
    }
}
