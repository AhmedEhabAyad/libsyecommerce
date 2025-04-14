<?php

namespace App\Http\Controllers\userSite;

use App\Http\Controllers\Controller;
use App\Services\orderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class orderController extends Controller
{
  private $service;
  public function __construct(orderService $service)
  {
    $this->service = $service;
  }
  public function confirm($id)
  {
    $checkAccess = $this->service->confirm($id);
    if ($checkAccess === null) {
      return redirect("adress")->with("failed", "the page is not accessible from you");
    } else if ($checkAccess === "cart") {
      return redirect("cart")->with("failed", "the page is not accessible from you");
    } else {
      return view("userSite.confirmPage", compact("checkAccess"));
    }
  }
  public function index()
  {
    $orders = $this->service->getByUser();
    return view("userSite.orders", compact("orders"));
  }
  public function notpaid()
  {
    $orders = $this->service->notpaid();
    return view("userSite.notpaid", compact("orders"));
  }
  public function reOrder($id)
  {
    $reOrder = $this->service->reOrder($id);
    if ($reOrder === null) {
      return redirect()->back();
    } else if ($reOrder === true) {
      return redirect("gateway");
    } else {
      return redirect()->back()->withErrors($reOrder);
    }
  }
  public function add()
  {
    $order = $this->service->add();
    if ($order === null) {
      return redirect("adress");
    } else if (isset($order["error"])) {
      return redirect("cart")->withErrors($order["error"]);
    } else {
      return redirect("gateway");
    }
  }
  public function webhook(Request $request)
  {
    return $this->service->webhook($request);
  }
}
