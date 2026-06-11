<?php

namespace App\Http\Controllers\AuthController;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Laravel\Passkeys\Actions\GenerateRegistrationOptions;
use Laravel\Passkeys\Actions\GenerateVerificationOptions;
use Laravel\Passkeys\Actions\StorePasskey;
use Laravel\Passkeys\Actions\VerifyPasskey;
use Laravel\Passkeys\Support\WebAuthn;

class PasskeyController extends Controller
{
    public function registerOptions(Request $request, GenerateRegistrationOptions $generate)
    {
        $user = $request->user();
        $options = $generate($user);
        
        $key = Str::uuid()->toString();
        Cache::put("passkey_reg_{$key}", WebAuthn::toJson($options), now()->addMinutes(5));
        
        return response()->json([
            'key' => $key,
            'options' => WebAuthn::toBrowserArray($options),
        ]);
    }

    public function register(Request $request, StorePasskey $storePasskey)
    {
        $request->validate([
            'key' => 'required|string',
            'name' => 'required|string',
            'credential' => 'required|array',
        ]);
        
        $key = $request->input('key');
        $serializedOptions = Cache::pull("passkey_reg_{$key}");
        
        if (!$serializedOptions) {
            return response()->json(['message' => 'Invalid or expired registration key.'], 400);
        }
        
        $options = WebAuthn::fromJson($serializedOptions);
        
        $passkey = $storePasskey(
            $request->user(),
            $request->input('name'),
            $request->input('credential'),
            $options
        );
        
        return response()->json(['message' => 'Passkey registered successfully.']);
    }

    public function loginOptions(Request $request, GenerateVerificationOptions $generate)
    {
        $options = $generate();
        
        $key = Str::uuid()->toString();
        Cache::put("passkey_login_{$key}", WebAuthn::toJson($options), now()->addMinutes(5));
        
        return response()->json([
            'key' => $key,
            'options' => WebAuthn::toBrowserArray($options),
        ]);
    }

    public function login(Request $request, VerifyPasskey $verifyPasskey)
    {
        $request->validate([
            'key' => 'required|string',
            'credential' => 'required|array',
        ]);
        
        $key = $request->input('key');
        $serializedOptions = Cache::pull("passkey_login_{$key}");
        
        if (!$serializedOptions) {
            return response()->json(['message' => 'Invalid or expired login key.'], 400);
        }
        
        $options = WebAuthn::fromJson($serializedOptions);
        
        $user = $verifyPasskey(
            $request->input('credential'),
            $options
        );
        
        if (!$user) {
            return response()->json(['message' => 'Invalid credentials.'], 401);
        }
        
        Auth::login($user);
        $token = $user->createToken('passkey')->plainTextToken;
        
        return response()->json(['token' => $token, 'user' => $user]);
    }
}
