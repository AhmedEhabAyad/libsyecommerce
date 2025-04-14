<?php

use App\Http\Controllers\dashboard\dashHomeController;
use App\Http\Controllers\dashboard\settingController;
use App\Http\Controllers\dashboard\categoryController;
use App\Http\Controllers\dashboard\orderController;
use App\Http\Controllers\dashboard\productsController;
use App\Http\Controllers\dashboard\productsColorsController;
use App\Http\Controllers\dashboard\productsSizesController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
  return view("user");
})->name("index");

Route::name("settings.")->group(function () {
  Route::get('settings', [settingController::class, "index"])->name("index");
  Route::put('settings', [settingController::class, "update"])->name("Post");
});

Route::prefix("category")->name("category.")->group(function () {
  Route::get('/', [categoryController::class, "index"])->name("index");
  Route::post('add', [categoryController::class, "add"])->name("add");
  Route::prefix('edit')->name("edit.")->group(function () {
    Route::get('{id}', [categoryController::class, "edit"])->name("index");
    Route::put('post', [categoryController::class, "editPost"])->name("post");
  });
  Route::delete('delete', [categoryController::class, "delete"])->name("delete");
});

Route::prefix('products')->name("products.")->group(function () {
  Route::get("/", [productsController::class, "index"])->name("index");
  Route::prefix("add")->name("add.")->group(function () {
    Route::get("/", [productsController::class, "add"])->name("index");
    Route::post("post", [productsController::class, "addPost"])->name("post");
  });
  Route::prefix("colorsize")->name("colsiz.")->group(function () {
    Route::get("/{id}", [productsController::class, "colorSizePage"])->name("get");
    Route::post("/add", [productsController::class, "addColorSize"])->name("add");
  });
  Route::prefix("edit")->name("edit.")->group(function () {
    Route::get("/{id}", [productsController::class, "edit"])->name("get");
    Route::put("put", [productsController::class, "editPost"])->name("put");
  });
  Route::delete("delete/{id}", [productsController::class, "delete"])->name("delete");
});

Route::prefix('colors')->name("colors.")->group(function () {
  Route::get("/", [productsColorsController::class, "index"])->name("index");
  Route::post("add", [productsColorsController::class, "add"])->name("add");
  Route::delete("delete", [productsColorsController::class, "delete"])->name("delete");
});

Route::prefix("sizes")->name("sizes.")->group(function () {
  Route::get("/", [productsSizesController::class, "index"])->name("index");
  Route::post("/add", [productsSizesController::class, "add"])->name("add");
  Route::delete("/delete", [productsSizesController::class, "delete"])->name("delete");
});

Route::prefix("orders")->name("orders.")->group(function () {
  Route::get("/", [orderController::class, "index"])->name("index");
  Route::get("/other", [orderController::class, "otherOrders"])->name("other");
  Route::patch("delivered", [orderController::class, "delivered"])->name("delivered");
});
