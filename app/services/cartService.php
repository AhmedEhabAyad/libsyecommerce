<?php

namespace App\Services;

use App\Models\products;
use App\Repositorties\cartRepo;
use App\Repositorties\productsRepo;
use Illuminate\Support\Facades\Auth;

class cartService
{
  private $repo;
  private $product;
  public function __construct(cartRepo $repo, productsRepo $product)
  {
    $this->repo = $repo;
    $this->product = $product;
  }
  public function getAll()
  {
    $products = $this->repo->getAll();
    $price = 0;
    foreach ($products as $product) {
      $price += $product->total_price;
    }
    return ["products" => $products, "price" => $price];
  }
  public function store($request)
  {
    $val = $request->validate([
      "products_id" => "required|exists:products,id",
      "product_color_sizes_id" => "required|exists:product_color_sizes,id",
      "price" => "required|numeric",
      "quantity" => "required|integer"
    ]);
    $check = $this->repo->checkExist($request->product_color_sizes_id);
    $product = $this->product->getById($request->products_id);
    $colorSize = $this->repo->getColorSizeId($request->product_color_sizes_id);
    if (($product->discount_price !== null ? $product->discount_price : $product->price) === $request->price && $colorSize->quantity - $colorSize->reserved_quantity >= $request->quantity && $check == null) {
      return $this->repo->store([...$request->except("price"), "total_price" => $request->price * $request->quantity, "user_id" => Auth::user()->id]);
    } else {
      return null;
    }
  }
  public function edit($request)
  {
    $val = $request->validate([
      "id" => "required|exists:cart,id",
      "newQuantity" => "required|integer"
    ]);
    $productCart = $this->repo->getById($request->id);
    $colorSize = $this->repo->getColorSizeId($productCart->product_color_sizes_id);
    $price = $productCart->total_price / $productCart->quantity;
    $totalPrice = $price * $request->newQuantity;
    if ($request->newQuantity <= $colorSize->quantity && $productCart->user_id === Auth::user()->id) {
      return $this->repo->editPost($request->id, ["quantity" => $request->newQuantity, "total_price" => $totalPrice]);
    } else {
      return null;
    }
  }
  public function delete($request)
  {
    $val = $request->validate([
      "id" => "required|exists:cart,id"
    ]);
    $productCart = $this->repo->getById($request->id);
    if ($productCart->user_id === Auth::user()->id) {
      return $this->repo->delete($request->id);
    } else {
      return null;
    }
  }
  public function deleteAll()
  {
    return $this->repo->deleteAll(Auth::user()->id);
  }
}
