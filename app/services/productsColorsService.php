<?php

namespace App\Services;

use App\repositorties\productsColorsRepo;

class productsColorsService
{
  private $repo;
  public function __construct(productsColorsRepo $repo)
  {
    $this->repo = $repo;
  }
  public function getAll()
  {
    return $this->repo->getAll();
  }
  public function store($request)
  {
    $val = $request->validate([
      "color" => "required|unique:products_colors,color"
    ]);
    return $this->repo->store($request->color);
  }
  public function delete($request)
  {
    $val = $request->validate([
      "id" => "required|exists:products_colors,id"
    ]);
    return $this->repo->delete($request->id);
  }
}
