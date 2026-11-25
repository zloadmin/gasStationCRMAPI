<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreFiscalizationRequest;
use App\Http\Requests\UpdateFiscalizationRequest;
use App\Http\Resources\FiscalizationResource;
use App\Models\Fiscalization;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class FiscalizationController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return FiscalizationResource::collection(
            Fiscalization::query()->orderByDesc('date')->orderByDesc('id')->paginate(15)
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
