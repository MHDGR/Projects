<?php

namespace App\Http\Controllers;

use App\Http\Resources\PilotResource;
use App\Models\Pilot;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        $data = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $pilot = Pilot::where('email', $data['email'])->first();

        if (! $pilot || ! Hash::check($data['password'], $pilot->password)) {
            return response()->json(['message' => 'ایمیل یا رمز عبور اشتباه است'], 401);
        }

        if ($pilot->status !== 'active') {
            return response()->json(['message' => 'حساب این خلبان فعال نیست'], 403);
        }

        $token = $pilot->createToken('pilot-token')->plainTextToken;

        return response()->json([
            'message' => 'ورود با موفقیت انجام شد',
            'token'   => $token,
            'data'    => new PilotResource($pilot),
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'خروج با موفقیت انجام شد']);
    }
}
