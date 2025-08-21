<?php

use App\Constants\RouteName;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {
    Route::post('/register', \App\Http\Controllers\Auth\RegisterController::class)->name(RouteName::AUTH_REGISTER);
    Route::post('/login', \App\Http\Controllers\Auth\LoginController::class)->name(RouteName::AUTH_LOGIN);
    Route::patch('/verify', \App\Http\Controllers\Auth\VerifyEmailController::class)->name(RouteName::AUTH_VERIFY);
    Route::post('/verify/resend', \App\Http\Controllers\Auth\ReSendVerificationEmailController::class)->name(RouteName::AUTH_VERIFY_RESEND);
    Route::post('/reset-password', \App\Http\Controllers\Auth\SendResetPasswordController::class)->name(RouteName::AUTH_RESET_PASSWORD_SEND);
    Route::patch('/reset-password', \App\Http\Controllers\Auth\ResetPasswordController::class)->name(RouteName::AUTH_RESET_PASSWORD);
    Route::post('/magic-link/send', \App\Http\Controllers\Auth\SendMagicLinkController::class)->name(RouteName::AUTH_MAGIC_LINK_SEND);
    Route::post('/magic-link', \App\Http\Controllers\Auth\MagicLinkLoginController::class)->name(RouteName::AUTH_MAGIC_LINK);
    Route::post('/token/refresh', \App\Http\Controllers\Auth\TokenRefreshController::class)->name(RouteName::AUTH_TOKEN_REFRESH);
});


