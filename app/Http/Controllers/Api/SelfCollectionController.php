<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\SelfCollectionDashboardRequest;
use App\Http\Requests\StoreSelfCollectionRequest;

use App\Http\Resources\SelfCollectionResource;
use App\Http\Resources\SelfCollectionTransactionResource;
use App\Models\SelfCollection;
use App\Models\SelfCollectionTransaction;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Collection;

class SelfCollectionController extends Controller
{
    /**
     * Список самоинкассаций.
     */
    public function index(): AnonymousResourceCollection
    {
        $items = SelfCollection::query()
            ->orderByDesc('date')
            ->paginate(20);

        return SelfCollectionResource::collection($items);
    }

    /**
     * Создание самоинкассации.
     */
    public function store(StoreSelfCollectionRequest $request): SelfCollectionResource
    {
        $item = SelfCollection::create($request->validated());

        return new SelfCollectionResource($item);
    }

    /**
     * Просмотр самоинкассации.
     */
    public function show(SelfCollection $selfCollection): SelfCollectionResource
    {
        return new SelfCollectionResource($selfCollection);
    }

    /**
     * Обновление самоинкассации.
     */
    public function update(
        StoreSelfCollectionRequest $request,
        SelfCollection             $selfCollection
    ): SelfCollectionResource
    {
        $selfCollection->update($request->validated());
        return new SelfCollectionResource($selfCollection);
    }

    /**
     * Удаление самоинкассации.
     */
    public function destroy(SelfCollection $selfCollection): JsonResponse
    {
        $selfCollection->delete();

        return response()->json([
            'message' => 'Самоинкассация успешно удалена.',
        ]);
    }
    public function dashboard(SelfCollectionDashboardRequest $request)
    {
        $dateFrom = $request->get('date_from') ? Carbon::parse($request->date_from) : null;
        $dateTo = $request->get('date_to') ? Carbon::parse($request->date_to) : null;
        $transactions = $this->getSelfCollectionTransactions($dateFrom, $dateTo);
        $selfCollections = $this->getSelCollections($dateFrom, $dateTo);
        $perPage = $request->has('per_page') ? (int) $request->per_page : null;
        $cashFlow = $this->getCashFlow($transactions, $selfCollections);

        return [
            // операции
            'transactions' => SelfCollectionTransactionResource::collection($transactions)->take($perPage),
            // самоинкассации
            'self_collection' => SelfCollectionResource::collection($selfCollections)->take($perPage),
            // движение средств
            'cash_flow' => $cashFlow->take($perPage),

            'last_self_collection' => $selfCollections
                ->sortByDesc('date')
                ->first(),

            // Общий баланс
            'total_balance' => $cashFlow->first()['balance'] ?? '0.00',

        ];

    }
    private function getSelfCollectionTransactions(?Carbon $dateFrom, ?Carbon $dateTo): Collection
    {
        $query = SelfCollectionTransaction::query();
        $query->when(
            $dateFrom ?? null,
            fn ($query, $date) => $query->whereDate('remote_created_at', '>=', $dateFrom)
        );
        $query->when(
            $dateTo ?? null,
            fn ($query, $date) => $query->whereDate('remote_created_at', '<=', $dateFrom)
        );
        return $query->orderByDesc('remote_created_at')->get();
    }
    private function getSelCollections(?Carbon $dateFrom, ?Carbon $dateTo): Collection
    {
        $query = SelfCollection::query();
        $query->when(
            $dateFrom ?? null,
            fn ($query, $date) => $query->whereDate('date', '>=', $date)
        );
        $query->when(
            $dateTo ?? null,
            fn ($query, $date) => $query->whereDate('date', '<=', $date)
        );
        return $query->orderByDesc('date')->get();
    }
    private function getCashFlow(
        Collection $transactions,
        Collection $selfCollection
    ): Collection {
        $items = collect()
            ->concat(
                $transactions->map(fn ($item) => [
                    'id' => $item->id,
                    'type' => 'transaction',
                    'date' => $item->remote_created_at,
                    'amount' => (float) $item->price,
                    'tid' => $item->tid,
                ])
            )
            ->concat(
                $selfCollection->map(fn ($item) => [
                    'id' => $item->id,
                    'type' => 'self_collection',
                    'date' => $item->date,
                    'amount' => -(float) $item->amount,
                    'tid' => null,
                ])
            )
            ->sortBy('date')
            ->values();

        $balance = 0;

        return $items
            ->map(function ($item) use (&$balance) {
                $balance += (int) round($item['amount'] * 100);

                $item['amount'] = number_format($item['amount'], 2, '.', '');
                $item['balance'] = number_format($balance / 100, 2, '.', '');

                return $item;
            })
            ->sortByDesc('date')
            ->values();
    }
}
