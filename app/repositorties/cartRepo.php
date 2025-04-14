<?php

namespace App\Repositorties;

use App\Models\cart;
use App\Models\product_color_sizes;
use App\Models\product_images;
use Illuminate\Support\Facades\Auth;

class cartRepo implements reposInterface
{
  private $cart;
  private $colorSize;
  private $image;
  public function __construct(cart $cart, product_color_sizes $colorSize, product_images $image)
  {
    $this->cart = $cart;
    $this->colorSize = $colorSize;
    $this->image = $image;
  }
  public function getAll()
  {
    $productsCart = $this->cart->where("user_id", Auth::user()->id)->with("products")->paginate(20);
    foreach ($productsCart as $i => $productCart) {
      $productsCart[$i]->image = ($this->image->where("products_id", $productCart->products_id)->first())->image;
      $productsCart[$i]->colorSize = $this->colorSize->where("id", $productCart->product_color_sizes_id)->with(["products_colors", "products_sizes"])->first();
      if ($productsCart[$i]->colorSize->quantity < $productCart->quantity) {
        $this->delete($productCart->id);
        unset($productsCart[$i]);
      }
    }
    return $productsCart;
  }
  public function store($request)
  {
    return $this->cart->create($request);
  }
  public function getById($id)
  {
    return $this->cart->find($id);
  }
  public function getColorSizeId($id)
  {
    return $this->colorSize->find($id);
  }
  public function checkExist($id)
  {
    $element = $this->cart->where("user_id", Auth::user()->id)->where("product_color_sizes_id", $id)->first();
    return $element;
  }
  public function editPost($id, $params)
  {
    $this->getById($id)->update($params);
  }
  public function delete($id)
  {
    return $this->getById($id)->delete();
  }
  public function deleteAll($user_id)
  {
    return $this->cart->where("user_id", $user_id)->delete();
  }
}
