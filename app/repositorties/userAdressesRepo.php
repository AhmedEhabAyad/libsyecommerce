<?php

namespace App\Repositorties;

use App\Models\user_adresses;
use Illuminate\Support\Facades\Auth;

class userAdressesRepo
{
  private $userAdress;
  public function __construct(user_adresses $userAdress)
  {
    $this->userAdress = $userAdress;
  }
  public function getAll()
  {
    return $this->userAdress->where("user_id", Auth::user()->id)->select("id", "full_adress", 'unit_number')->get();
  }
  public function store($request)
  {
    return $this->userAdress->create($request);
  }
  public function getById($id)
  {
    return $this->userAdress->find($id);
  }
}
