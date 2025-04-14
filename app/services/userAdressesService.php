<?php

namespace App\Services;

use App\Repositorties\userAdressesRepo;
use Illuminate\Support\Facades\Auth;

class userAdressesService
{
  private $repo;
  public function __construct(userAdressesRepo $repo)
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
      "city" => "required|string",
      "full_adress" => "required|string",
      "unit_number" => "nullable|integer"
    ]);
    return $this->repo->store(["user_id" => Auth::user()->id, ...$val]);
  }
}
