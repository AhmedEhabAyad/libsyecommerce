<?php

use App\Http\Controllers\authController;
use App\Http\Controllers\userSite\orderController;
use App\Http\Middleware\runReleaseReservedStock;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\AdminAuth;
use App\Http\Middleware\EnsureEmailIsNotVerified;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

Route::get('/', [authController::class, "login"])->name('login')->middleware(runReleaseReservedStock::class);
Route::post('/postlogin', [authController::class, 'postlogin'])->middleware(runReleaseReservedStock::class);

Route::get('/register', [authController::class, "register"])->middleware(runReleaseReservedStock::class)->name('register');
Route::post('/postregister', [authController::class, 'postregister'])->middleware(runReleaseReservedStock::class);

Route::prefix("email/verify")->middleware(runReleaseReservedStock::class)->name("verification.")->group(function () {
  Route::get("notice", [authController::class, "notice"])->middleware(["auth", EnsureEmailIsNotVerified::class])->name("notice");
  Route::get("/email/verify/{id}/{hash}", [authController::class, "verify"])->middleware("signed")->name("verify");
  Route::get("/", function () {
    return view("dashboard.auth.email");
  })->middleware(EnsureEmailIsNotVerified::class)->name("index");
});

Route::get('/logout', [authController::class, 'logout'])->middleware(['auth', runReleaseReservedStock::class])->name("logout");

Route::middleware([AdminAuth::class, runReleaseReservedStock::class])->prefix("dashboard")->name("admin.")->group(function () {
  require base_path('routes/admin.php');
});

Route::middleware(["auth", runReleaseReservedStock::class])->name("user.")->group(function () {
  require base_path("routes/user.php");
});


Route::post("order/webhook", [orderController::class, "webhook"])->name("webhook");
