<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\FiscalizationIndexRequest;
use App\Http\Requests\StoreFiscalizationRequest;
use App\Http\Requests\UpdateFiscalizationRequest;
use App\Http\Resources\FiscalizationResource;
use App\Models\Fiscalization;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class FiscalizationController extends Controller
{
    public function index(FiscalizationIndexRequest $request): AnonymousResourceCollection
    {

        $filters = $request->validated();

        $query = Fiscalization::query()->orderByDesc('date')->orderByDesc('id');

        $query->when(
            $filters['date_from'] ?? null,
            fn ($query, $date) => $query->whereDate('date', '>=', $date)
        );

        $query->when(
            $filters['date_to'] ?? null,
            fn ($query, $date) => $query->whereDate('date', '<=', $date)
        );

        $query->when(
            $filters['type'] ?? null,
            fn ($query, $type) => $query->where('type', $type)
        );

        return FiscalizationResource::collection(
            $query->paginate($filters['per_page'] ?? 15)
        );
    }

    public function store(StoreFiscalizationRequest $request): FiscalizationResource
    {
        return new FiscalizationResource(Fiscalization::create($request->validated()));
    }

    public function show(Fiscalization $fiscalization): FiscalizationResource
    {
        return new FiscalizationResource($fiscalization);
    }

    public function update(UpdateFiscalizationRequest $request, Fiscalization $fiscalization): FiscalizationResource
    {
        $fiscalization->update($request->validated());

        return new FiscalizationResource($fiscalization);
    }

    public function destroy(Fiscalization $fiscalization): Response
    {
        $fiscalization->delete();

        return response()->noContent();
    }
}
