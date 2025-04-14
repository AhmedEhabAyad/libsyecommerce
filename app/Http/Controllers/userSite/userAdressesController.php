<?php

namespace App\Http\Controllers\userSite;

use App\Http\Controllers\Controller;
use App\Services\userAdressesService;
use Illuminate\Http\Request;

class userAdressesController extends Controller
{
  private $service;
  public function __construct(userAdressesService $service)
  {
    $this->service = $service;
  }
  public function index()
  {
    $adresses = $this->service->getAll();
    return view("userSite.adress", compact("adresses"));
  }
  public function add(Request $request)
  {
    $this->service->store($request);
    return redirect("adress");
  }
}
