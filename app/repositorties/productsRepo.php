<?php

namespace App\Repositorties;

use App\Models\product_color_sizes;
use App\Models\products;

class productsRepo implements reposInterface
{
  private $products;
  private $colorSize;
  public function __construct(products $products, product_color_sizes $colorSize)
  {
    $this->products = $products;
    $this->colorSize = $colorSize;
  }
  // user
  public function getProductWithChilds($id)
  {
    return [
      "product" => $this->products->with("images")->find($id),
      "colorsSizes" => $this->colorSize->with("products_colors")->with("products_sizes")->where("product_id", $id)->where("quantity", ">", 0)->whereColumn("reserved_quantity", "!=", "quantity")->get()->groupBy("products_color_id")
    ];
  }
  // dashboard
  public function getAll()
  {
    return $this->products->with("images")->paginate(20);
  }
  public function store($params)
  {
    return $this->products->create($params);
  }
  public function storeImg($image, $id)
  {
    return $this->getById($id)->images()->create(["image" => $image, "products_id" => $id]);
  }
  public function addColorSize($color, $sizes, $quantity, $id)
  {
    $product = $this->getById($id);
    $i = 0;
    foreach ($sizes as $size) {
      $product->product_color_size()->create(["product_id" => $id, "products_size_id" => $size, "products_color_id" => $color, "quantity" => $quantity[$i++]]);
    }
  }
  public function productWithColor($id)
  {
    return $this->getById($id)->product_color_size()->get();
  }
  public function getById($id)
  {
    return $this->products->find($id);
  }
  public function getWithImg($id)
  {
    return $this->products->with("images")->find($id);
  }
  public function editPost($id, $params)
  {
    return $this->getById($id)->update($params);
  }
  public function delete($id)
  {
    return $this->getById($id)->delete();
  }
}
