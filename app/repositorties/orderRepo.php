<?php

namespace App\Repositorties;

use App\Models\cart;
use App\Models\order_details;
use App\Models\orders;
use App\Models\product_color_sizes;
use App\Models\products;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class orderRepo
{
  private $orderTable;
  private $orderDetails;
  private $colorSize;
  private $products;
  public function __construct(orders $orders, order_details $order_details, product_color_sizes $colorSize, products $products)
  {
    $this->orderTable = $orders;
    $this->orderDetails = $order_details;
    $this->colorSize = $colorSize;
    $this->products = $products;
  }
  // admin functions
  public function getAll()
  {
    $orders = $this->orderTable->where("payment_status", 1)->where("status", "not delivered")->with("user")->with("adress")->with("details")->paginate(20);
    foreach ($orders as $order) {
      foreach ($order->details as $detail) {
        $detail->product = $this->orderDetails->find($detail->id)->product()->first();
        $detail->product_color_size = $this->orderDetails->find($detail->id)->productColorSize()->with("products_sizes")->with("products_colors")->first();
      }
    }
    return $orders;
  }
  public function otherOrders()
  {
    $orders = $this->orderTable->where("payment_status", 0)->orWhere("status", "delivered")->with("user")->with("adress")->with("details")->orderBy("status", "desc")->paginate(20);
    foreach ($orders as $order) {
      foreach ($order->details as $detail) {
        $detail->product = $this->orderDetails->find($detail->id)->product()->first();
        $detail->product_color_size = $this->orderDetails->find($detail->id)->productColorSize()->with("products_sizes")->with("products_colors")->first();
      }
    }
    return $orders;
  }
  public function delivered($id)
  {
    return $this->orderTable->find($id)->update(["status" => "delivered"]);
  }
  // user functions
  public function store($request, $details)
  {
    $order = DB::transaction(function () use ($request, $details) {
      $order = $this->orderTable->create($request);
      foreach ($details as $detail) {
        $productColorSize = $this->colorSize->where("id", $detail->product_color_sizes_id)->lockForUpdate()->first();
        if ($productColorSize->reserved_quantity + $detail->quantity > $productColorSize->quantity) {
          throw new Exception("quantity is not valid");
        }
        $this->colorSize->find($detail->product_color_sizes_id)->increment("reserved_quantity", $detail->quantity);
        $this->orderDetails->create([
          "order_id" => $order->id,
          "products_id" => $detail->products_id,
          "product_color_size_id" => $detail->product_color_sizes_id,
          "quantity" => $detail->quantity,
          "price" => $detail->total_price
        ]);
      }
      return $order;
    });
    return $order;
  }
  public function getById($id)
  {
    return $this->orderTable->find($id);
  }
  public function getByUser($id)
  {
    return $this->orderTable->where("user_id", $id)->where("payment_status", 1)->with("adress")->orderBy("status")->orderBy("created_at", "DESC")->paginate(50);
  }
  public function notpaid($id)
  {
    return $this->orderTable->where("user_id", $id)->where("payment_status", 0)->with("adress")->orderBy("created_at", "DESC")->paginate(50);
  }
  public function updatePaymentStatus($id, $payment_id)
  {
    $orderDetails = $this->orderDetails->where("order_id", $id)->get();
    foreach ($orderDetails as $detail) {
      if (!$detail->is_stock_deducted) {
        $this->colorSize->find($detail->product_color_size_id)->decrement("reserved_quantity", $detail->quantity);
      }
      if ($detail->quantity > $this->colorSize->find($detail->product_color_size_id)->first("quantity")->quantity) {
        \Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));
        \Stripe\Refund::create([
          'charge' => $payment_id,
        ]);
      } else {
        $this->colorSize->find($detail->product_color_size_id)->decrement("quantity", $detail->quantity);
        $product = $this->colorSize->where("product_id", $detail->products_id)->get(["quantity"]);
        $check = false;
        foreach ($product as $colorSize) {
          if ($colorSize->quantity > 0) {
            $check = true;
          }
        }
        if ($check === false) {
          $this->products->find($detail->products_id)->delete();
        }
      }
    }
    return $this->getById($id)->update(["payment_id" => $payment_id]);
  }
  public function orderExpire()
  {
    $orders = $this->orderTable->where("payment_status", 0)->where("created_at", "<", now()->subMinutes(60))->with("details")->get();
    foreach ($orders as $order) {
      foreach ($order->details as $detail) {
        if ($detail->is_stock_deducted) {
          continue;
        }
        $this->colorSize->find($detail->product_color_size_id)->decrement("reserved_quantity", $detail->quantity);
        $this->orderDetails->find($detail->id)->update(["is_stock_deducted" => true]);
      }
    }
  }
  public function reOrder($id)
  {
    DB::transaction(function () use ($id) {
      foreach ($this->orderDetails->where("order_id", $id)->get() as $detail) {
        $productColorSize = $this->colorSize->where("id", $detail->product_color_size_id)->lockForUpdate()->first();
        if ($detail->quantity + $productColorSize->reserved_quantity > $productColorSize->quantity) {
          $this->orderDetails->find($detail->id)->delete();
          throw new Exception("the quantity is invalid");
        } else {
          $this->orderDetails->find($detail->id)->update(["is_stock_deducted" => false]);
          $this->colorSize->find($detail->product_color_size_id)->increment("reserved_quantity", $detail->quantity);
        }
      }
    });
  }
  public function getFirstDetail($id)
  {
    return $this->orderDetails->where("order_id", $id)->first("is_stock_deducted");
  }
  public function checkQuantity($id)
  {
    $order = $this->orderDetails->where("order_id", $id)->get(["quantity", "product_color_size_id"]);
    foreach ($order as $detail) {
      $product = $this->colorSize->find($detail->product_color_size_id)->first(["quantity", "reserved_quantity"]);
      if ($product->reserved_quantity + $detail->quantity > $product->quantity) {
        throw new Exception("quantity is invalid please return and choose a correct quantity");
      } else {
        continue;
      }
    }
  }
  public function editPost($id, $params) {}
  public function delete($id) {}
}
