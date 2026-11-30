<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFoodRequest;
use App\Http\Requests\UpdateFoodRequest;
use App\Http\Resources\FoodResource;
use App\Models\Food;
use Illuminate\Http\JsonResponse;

class FoodController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(['data' => FoodResource::collection(Food::all())]);
    }

    public function store(StoreFoodRequest $request): JsonResponse
    {
        $food = Food::create($request->validated());

        return response()->json([
            'message' => 'غذا با موفقیت به منو اضافه شد',
            'data'    => new FoodResource($food),
        ], 201);
    }

    public function show(Food $food): JsonResponse
    {
        return response()->json(['data' => new FoodResource($food)]);
    }

    public function update(UpdateFoodRequest $request, Food $food): JsonResponse
    {
        $food->update($request->validated());

        return response()->json([
            'message' => 'اطلاعات غذا با موفقیت بروزرسانی شد',
            'data'    => new FoodResource($food->fresh()),
        ]);
    }

    public function destroy(Food $food): JsonResponse
    {
        $food->delete();

        return response()->json(['message' => 'غذا با موفقیت حذف شد']);
    }
}
