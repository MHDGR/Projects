<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAirplaneRequest;
use App\Http\Requests\UpdateAirplaneRequest;
use App\Http\Resources\AirplaneResource;
use App\Models\Airplane;
use Illuminate\Http\JsonResponse;

class AirplaneController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'data' => AirplaneResource::collection(Airplane::all()),
        ]);
    }

    public function store(StoreAirplaneRequest $request): JsonResponse
    {
        $airplane = Airplane::create($request->validated());

        return response()->json([
            'message' => 'هواپیما با موفقیت ایجاد شد',
            'data'    => new AirplaneResource($airplane),
        ], 201);
    }

    public function show(Airplane $airplane): JsonResponse
    {
        return response()->json([
            'data' => new AirplaneResource($airplane),
        ]);
    }

    public function update(UpdateAirplaneRequest $request, Airplane $airplane): JsonResponse
    {
        $airplane->update($request->validated());

        return response()->json([
            'message' => 'اطلاعات هواپیما با موفقیت بروزرسانی شد',
            'data'    => new AirplaneResource($airplane->fresh()),
        ]);
    }

    public function destroy(Airplane $airplane): JsonResponse
    {
        $airplane->delete();

        return response()->json([
            'message' => 'هواپیما با موفقیت حذف شد',
        ]);
    }
}
