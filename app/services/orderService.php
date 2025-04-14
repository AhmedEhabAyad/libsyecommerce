<?php

namespace App\Services;

use App\Repositorties\cartRepo;
use App\Repositorties\orderRepo;
use App\Repositorties\userAdressesRepo;
use DateTime;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Stripe\Webhook;
use Illuminate\Support\Facades\Log;
use Mockery\Expectation;
use Stripe\Stripe;

class orderService
{
  private $repo;
  private $cart;
  private $userAdresses;
  public function __construct(orderRepo $repo, cartRepo $cartRepo, userAdressesRepo $userAdresses)
  {
    $this->repo = $repo;
    $this->cart = $cartRepo;
    $this->userAdresses = $userAdresses;
  }
  // admin functions
  public function getAll()
  {
    return $this->repo->getAll();
  }
  public function otherOrders()
  {
    return $this->repo->otherOrders();
  }
  public function delivered($request)
  {
    $val = $request->validate([
      "id" => "required|exists:orders,id"
    ]);
    return $this->repo->delivered($request->id);
  }
  // user functions
  public function confirm($id)
  {
    $adress = $this->userAdresses->getById($id);
    if ($adress->user_id === Auth::user()->id) {
      $cart = $this->cart->getAll();
      $totalPrice = 0;
      foreach ($cart as $product) {
        $totalPrice += $product->total_price;
      }
      if (count($cart) === 0) {
        return "cart";
      }
      Session::put("adress", $id);
      Session::put("price", $totalPrice);
      Session::put("quantity", count($cart));
      return ["price" => $totalPrice, "quantity" => count($cart)];
    } else {
      return null;
    }
  }
  public function getByUser()
  {
    return $this->repo->getByUser(Auth::user()->id);
  }
  public function notpaid()
  {
    return $this->repo->notpaid(Auth::user()->id);
  }
  public function reOrder($id)
  {
    $order = $this->repo->getById($id);
    $orderDetail = $this->repo->getFirstDetail($id);
    if ($order->user_id == Auth::user()->id) {
      if (!Session::has("price")) {
        Session::put("price", $order->total_price);
        Session::put("order", $order->id);
      }
      if ($orderDetail->is_stock_deducted) {
        try {
          $this->repo->reOrder($id);
        } catch (\Exception $e) {
          return $e->getMessage();
        }
      }
      return true;
    } else {
      return null;
    }
  }
  public function add()
  {
    $cart = $this->cart->getAll();
    if (Session::has("adress")) {
      try {
        $order = $this->repo->store([
          "user_id" => Auth::user()->id,
          "user_adresses_id" => Session::get("adress"),
          "payment_status" => false,
          "num_of_products" => Session::get("quantity"),
          "total_price" => Session::get("price")
        ], $cart);
      } catch (\Exception $e) {
        return ["error" => $e->getMessage()];
      }
      $this->cart->deleteAll(Auth::user()->id);
      Session::remove("adress");
      Session::remove("quantity");
      Session::put("order", $order->id);
      return $order;
    } else {
      return null;
    }
  }
  public function webhook($request)
  {
    Stripe::setApiKey(config("stripe.webhook"));
    $signature = $request->header("Stripe-Signature");
    try {
      $event = Webhook::constructEvent(
        $request->getContent(),
        $signature,
        config(
          "stripe.webhook"
        )
      );
      $session = $event->data->object;
      $this->repo->updatePaymentStatus(
        $session->metadata->order_id,
        $session->id,
      );
      return response()->json(['status' => 'success']);
    } catch (\Exception $e) {
      Log::error('Stripe Webhook Error: ' . $e->getMessage());
      return response()->json(['error' => 'Webhook handling error'], 500);
    }
  }
}
