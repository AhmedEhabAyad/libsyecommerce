<?php

namespace App\Services;

use App\Repositorties\cartRepo;
use App\Repositorties\orderRepo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Stripe\Charge;
use Stripe\Stripe;

class gatewayService
{
  private $cart;
  private $orderService;
  private $orderRepo;
  public function __construct(cartRepo $cartRepo, orderService $orderService, orderRepo $orderRepo)
  {
    $this->cart = $cartRepo;
    $this->orderService = $orderService;
    $this->orderRepo = $orderRepo;
  }
  public function post($request)
  {
    $val = $request->validate([
      "token_id" => "required"
    ]);
    if (!Session::has("price")) {
      return "session";
    }
    try {
      $this->orderRepo->checkQuantity(Session::get("order"));
      Stripe::setApiKey(config("stripe.stripe_secret"));
      $charge = Charge::create([
        "amount" => Session::get("price") * 100,
        "currency" => "usd",
        "source" => $request->token_id,
        "metadata" => [
          "order_id" => Session::get("order")
        ]
      ]);
      return "success";
    } catch (\Exception $e) {
      log::info("payment error", ["message" => $e->getMessage()]);
      return ["error" => $e->getMessage()];
    }
  }
}
