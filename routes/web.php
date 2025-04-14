<?php

use App\Http\Controllers\authController;
use App\Http\Controllers\userSite\orderController;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\AdminAuth;
use App\Http\Middleware\EnsureEmailIsNotVerified;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

Route::get('/', [authController::class, "login"])->name('login');
Route::post('/postlogin', [authController::class, 'postlogin']);

Route::get('/register', [authController::class, "register"])->name('register');
Route::post('/postregister', [authController::class, 'postregister']);

Route::prefix("email/verify")->name("verification.")->group(function () {
  Route::get("notice", [authController::class, "notice"])->middleware(["auth", EnsureEmailIsNotVerified::class])->name("notice");
  Route::get("/email/verify/{id}/{hash}", [authController::class, "verify"])->middleware("signed")->name("verify");
  Route::get("/", function () {
    return view("dashboard.auth.email");
  })->middleware(EnsureEmailIsNotVerified::class)->name("index");
});

Route::get('/logout', [authController::class, 'logout'])->middleware('auth')->name("logout");

Route::middleware(AdminAuth::class)->prefix("dashboard")->name("admin.")->group(function () {
  require base_path('routes/admin.php');
});

Route::middleware("auth")->name("user.")->group(function () {
  require base_path("routes/user.php");
});


Route::post("order/webhook", [orderController::class, "webhook"])->name("webhook");
