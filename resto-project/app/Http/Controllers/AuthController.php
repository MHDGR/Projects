<?php

namespace App\Http\Controllers;

use App\Http\Resources\RestaurantUserResource;
use App\Models\RestaurantUser;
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

        $user = RestaurantUser::where('email', $data['email'])->first();

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            return response()->json(['message' => 'ایمیل یا رمز عبور اشتباه است'], 401);
        }

        $token = $user->createToken('restaurant-token')->plainTextToken;

        return response()->json([
            'message' => 'ورود با موفقیت انجام شد',
            'token'   => $token,
            'data'    => new RestaurantUserResource($user),
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'خروج با موفقیت انجام شد']);
    }
}
