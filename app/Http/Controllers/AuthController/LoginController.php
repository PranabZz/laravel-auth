<?php

namespace App\Http\Controllers\AuthController;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /**
     * Handle an incoming login request.
     */
    public function login(LoginRequest $request): JsonResponse
    {
        $credentials = $request->only("email", "password");
        $remember = $request->boolean("remember");

        if (!Auth::attempt($credentials, $remember)) {
            return response()->json(
                [
                    "message" => "Invalid credentials",
                ],
                401,
            );
        }

        $user = $request->user();

        $token = $user->createToken("mobile")->plainTextToken;

        return response()->json([
            "user" => $user,
            "token" => $token,
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json(
            [
                "message" => "Logged out successfully",
            ],
            200,
        );
    }
}
