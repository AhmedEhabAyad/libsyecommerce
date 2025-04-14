<?php

use App\Http\Controllers\userSite\userAdressesController;
use App\Http\Controllers\userSite\cartController;
use App\Http\Controllers\userSite\gatewayController;
use App\Http\Controllers\userSite\orderController;
use App\Http\Controllers\userSite\productsController;
use Illuminate\Support\Facades\Route;

Route::get("/home", [productsController::class, "index"])->name("home");

Route::get("/products/{id}", [productsController::class, "getByCategory"])->name("products");
Route::get("/product/{id}", [productsController::class, "getProduct"])->name("product");

Route::prefix("cart")->name("cart.")->group(function () {
  Route::get("", [cartController::class, "index"])->name("index");
  Route::post("add", [cartController::class, "add"])->name("add");
  Route::patch("edit", [cartController::class, "edit"])->name("edit");
  Route::delete("delete", [cartController::class, "delete"])->name("delete");
  Route::delete("deleteAll", [cartController::class, "deleteAll"])->name("deleteAll");
});

Route::prefix("adress")->middleware("verified")->name("adress.")->group(function () {
  Route::get("", [userAdressesController::class, "index"])->name("index");
  Route::post("add", [userAdressesController::class, "add"])->name("add");
});

Route::prefix("order")->middleware("verified")->name("order.")->group(function () {
  Route::get("confirm/{id}", [orderController::class, "confirm"])->name("confirm");
  Route::get("/", [orderController::class, "index"])->name("index");
  Route::get("/notpaid", [orderController::class, "notpaid"])->name("notpaid");
  Route::get("confirmpayment/{id}", [orderController::class, "reOrder"])->name("confirmPayment");
  Route::get("add", [orderController::class, "add"])->name("add");
});

Route::prefix("gateway")->middleware("verified")->name("gateway.")->group(function () {
  Route::get("/", [gatewayController::class, "gateway"])->name("index");
  Route::post("post", [gatewayController::class, "post"])->name("post");
});

Route::get("user", function () {
  return view("user");
})->name("user");
