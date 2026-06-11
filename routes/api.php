<?php

use App\Http\Controllers\AuthController\LoginController;
use App\Http\Controllers\AuthController\OAuthController;
use App\Http\Controllers\AuthController\PasskeyController;
use App\Http\Controllers\AuthController\RegisterController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/* --------- Health ---------- */

Route::get("/health", function () {
    return response()->json(["status" => "ok"]);
});

/* --------- Auth  ---------- */
Route::post("/login", [LoginController::class, "login"]);
Route::post("/register", [RegisterController::class, "register"]);
Route::get("/auth/{provider}/redirect", [OAuthController::class, "redirect"]);
Route::get("/auth/{provider}/callback", [
    OAuthController::class,
    "handleCallback",
]);
Route::post("/passkey/login/options", [
    PasskeyController::class,
    "loginOptions",
]);
Route::post("/passkey/login", [PasskeyController::class, "login"]);

/* --------- Auth with Middleware ---------- */

Route::middleware("auth:sanctum")->group(function () {
    Route::get("/user", function (Request $request) {
        return $request->user();
    });

    Route::post("/logout", [LoginController::class, "logout"]);

    Route::post("/passkey/register/options", [
        PasskeyController::class,
        "registerOptions",
    ]);
    Route::post("/passkey/register", [PasskeyController::class, "register"]);
});
