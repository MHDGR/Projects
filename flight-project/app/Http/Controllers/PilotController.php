<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePilotRequest;
use App\Http\Requests\UpdatePilotRequest;
use App\Http\Resources\PilotResource;
use App\Models\Pilot;
use Illuminate\Http\JsonResponse;

class PilotController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'data' => PilotResource::collection(Pilot::all()),
        ]);
    }

    public function store(StorePilotRequest $request): JsonResponse
    {
        $pilot = Pilot::create($request->validated());

        return response()->json([
            'message' => 'خلبان با موفقیت ثبت شد',
            'data'    => new PilotResource($pilot),
        ], 201);
    }

    public function show(Pilot $pilot): JsonResponse
    {
        return response()->json([
            'data' => new PilotResource($pilot),
        ]);
    }

    public function update(UpdatePilotRequest $request, Pilot $pilot): JsonResponse
    {
        $pilot->update($request->validated());

        return response()->json([
            'message' => 'اطلاعات خلبان با موفقیت بروزرسانی شد',
            'data'    => new PilotResource($pilot->fresh()),
        ]);
    }

    public function destroy(Pilot $pilot): JsonResponse
    {
        $pilot->delete();

        return response()->json([
            'message' => 'خلبان با موفقیت حذف شد',
        ]);
    }
}
