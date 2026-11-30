<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRestaurantUserRequest;
use App\Http\Requests\UpdateRestaurantUserRequest;
use App\Http\Resources\RestaurantUserResource;
use App\Models\RestaurantUser;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RestaurantUserController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(['data' => RestaurantUserResource::collection(RestaurantUser::all())]);
    }

    public function store(StoreRestaurantUserRequest $request): JsonResponse
    {
        $user = RestaurantUser::create($request->validated());

        return response()->json([
            'message' => 'کاربر با موفقیت ثبت شد',
            'data'    => new RestaurantUserResource($user),
        ], 201);
    }

    public function show(Request $request, RestaurantUser $user): JsonResponse
    {
        $this->ensureSelf($request, $user);

        return response()->json(['data' => new RestaurantUserResource($user)]);
    }

    public function update(UpdateRestaurantUserRequest $request, RestaurantUser $user): JsonResponse
    {
        $this->ensureSelf($request, $user);
        $user->update($request->validated());

        return response()->json([
            'message' => 'اطلاعات کاربر با موفقیت بروزرسانی شد',
            'data'    => new RestaurantUserResource($user->fresh()),
        ]);
    }

    public function destroy(Request $request, RestaurantUser $user): JsonResponse
    {
        $this->ensureSelf($request, $user);
        $user->delete();

        return response()->json(['message' => 'کاربر با موفقیت حذف شد']);
    }

    private function ensureSelf(Request $request, RestaurantUser $user): void
    {
        abort_unless($request->user()->id === $user->id, 403, 'فقط اطلاعات خودتان قابل دسترسی است');
    }
}
