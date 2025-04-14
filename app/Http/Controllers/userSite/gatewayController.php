<?php

namespace App\Http\Controllers\userSite;

use App\Http\Controllers\Controller;
use App\Services\gatewayService;
use Illuminate\Http\Request;

class gatewayController extends Controller
{
  private $service;

  public function __construct(gatewayService $service)
  {
    $this->service = $service;
  }
  public function gateway()
  {
    return view("userSite.gateway");
  }
  public function post(Request $request)
  {
    $payment = $this->service->post($request);
    if (isset($payment["error"])) {
      return response()->json(["message" => $payment["error"]]);
    } else if ($payment === "session") {
      return response()->json(["message" => "session expired, please go to orders page and confirm order from there"]);
    } else {
      return response()->json(["message" => "success"]);
    }
  }
}
