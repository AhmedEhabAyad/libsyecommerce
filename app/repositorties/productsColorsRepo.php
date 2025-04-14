<?php

namespace App\Repositorties;

use App\Models\products_colors;

class productsColorsRepo
{
  private $colors;
  public function __construct(products_colors $colors)
  {
    $this->colors = $colors;
  }
  public function getAll()
  {
    return $this->colors->get();
  }
  public function store($hex)
  {
    return $this->colors->create(["color" => $hex]);
  }
  public function delete($id)
  {
    return $this->colors->find($id)->delete();
  }
}
