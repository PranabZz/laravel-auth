<?php

namespace App\Http\Controllers\AuthController;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;

class OAuthController extends Controller
{
    public function redirect(string $provider): \Symfony\Component\HttpFoundation\RedirectResponse
    {
        if (!in_array($provider, ["github", "discord"])) {
            return response()->json(
                ["message" => "Invalid auth provider"],
                400,
            );
        }

        return Socialite::driver($provider)->stateless()->redirect();
    }

    public function handleCallback(
        Request $request,
        string $provider,
    ): JsonResponse|RedirectResponse {
        if (!in_array($provider, ["github", "discord"])) {
            return response()->json(
                ["message" => "Invalid auth provider"],
                400,
            );
        }

        try {
            $socialUser = Socialite::driver($provider)->stateless()->user();

            $user = User::updateOrCreate(
                [
                    "provider_name" => $provider,
                    "provider_id" => $socialUser->getId(),
                ],
                [
                    "name" =>
                        $socialUser->getName() ?? $socialUser->getNickname(),
                    "email" => $socialUser->getEmail(),
                ],
            );

            $token = $user->createToken("mobile")->plainTextToken;

            if ($request->has('mobile')) {
                return redirect("myapp://auth/callback?token={$token}");
            }

            return response()->json([
                "user" => $user,
                "token" => $token,
            ]);
        } catch (\Exception $e) {
            return response()->json(
                [
                    "message" => "Unauthorized via OAuth provider",
                    "error" => $e->getMessage(),
                ],
                401,
            );
        }
    }
}
