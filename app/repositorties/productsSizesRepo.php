<?php

namespace App\Repositorties;

use App\Models\products_sizes;

class productsSizesRepo
{
  private $sizes;
  public function __construct(products_sizes $sizes)
  {
    $this->sizes = $sizes;
  }
  public function getAll()
  {
    return $this->sizes->orderByRaw('CAST(size AS UNSIGNED) ASC')->get();
  }
  public function store($size)
  {
    return $this->sizes->create(["size" => $size]);
  }
  public function delete($id)
  {
    return $this->sizes->find($id)->delete();
  }
}
