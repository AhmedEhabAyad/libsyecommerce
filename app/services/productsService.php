<?php

namespace App\Services;

use App\Repositorties\productsRepo;
use App\Utils\ImageUpload;

class productsService
{
  private $repo;
  public function __construct(productsRepo $productsRepo)
  {
    $this->repo = $productsRepo;
  }
  // user
  public function getProductWithChilds($id)
  {
    return $this->repo->getProductWithChilds($id);
  }
  // dashboard
  public function getAll()
  {
    return $this->repo->getAll();
  }
  public function store($request)
  {
    $val = $request->validate([
      "category_id" => "required|exists:categories,id",
      "name" => "required|unique:products,name|max:255",
      "description" => "required",
      "images" => "required",
      "images.*" => "image|mimes:jpeg,png,jpg,gif,svg|max:2048",
      "price" => "required|numeric|between:0,9999.99",
      "discount_price" => "nullable|numeric|between:0,9999.99"
    ]);
    $product = $this->repo->store($request->except("images"));
    foreach ($request->images as $image) {
      $image = ImageUpload::uploadImageStorage("products", $image);
      $this->repo->storeImg($image, $product->id);
    }
    return $product->id;
  }
  public function checkIfExist($id)
  {
    $product = $this->repo->getById($id);
    if ($product === null) {
      return false;
    } else {
      return true;
    }
  }
  public function addColorSize($request)
  {
    $val = $request->validate([
      "id" => "required|exists:products,id",
      "color" => "required|exists:products_Colors,id",
      "sizes" => "required",
      "sizes.*" => "exists:products_sizes,id",
      "quantity" => "required",
      "quantity.*" => "nullable|numeric",
    ]);
    foreach ($this->repo->productWithColor($request->id) as $color) {
      if ($color->products_color_id == $request->color) {
        return "color is exist";
      }
    }
    return $this->repo->addColorSize($request->color, $request->sizes, $request->quantity, $request->id);
  }
  public function edit($id)
  {
    return $this->repo->getById($id);
  }
  public function editPost($request)
  {
    $val = $request->validate([
      "id" => "required|exists:products,id",
      "category" => "required|exists:categories,id",
      "name" => "required|unique:categories,name|max:255",
      "description" => "required",
      "images.*" => "image|mimes:jpeg,png,jpg,gif,svg|max:2048",
      "price" => "required|numeric|between:0,9999.99",
      "discount" => "nullable|numeric|between:0,9999.99"
    ]);
    $params = [
      "category_id" => $request->category,
      "name" => $request->name,
      "description" => $request->description,
      "price" => $request->price,
      "discount_price" => $request->discount
    ];
    if (isset($request->images)) {
      foreach ($request->images as $img) {
        $image = ImageUpload::uploadImageStorage("products", $img);
        $this->repo->storeImg($image, $request->id);
      }
    }
    return $this->repo->editPost($request->id, $params);
  }
  public function delete($id)
  {
    $check = $this->repo->getWithImg($id);
    if ($check) {
      foreach ($check->images as $img) {
        ImageUpload::deleteImageStorage($img->image);
      }
      return $this->repo->delete($id);
    }
  }
}
