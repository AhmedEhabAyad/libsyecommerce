<?php

namespace App\Http\Controllers\userSite;

use App\Http\Controllers\Controller;
use App\Services\cartService;
use Illuminate\Http\Request;

class cartController extends Controller
{
    private $service;
    public function __construct(cartService $service)
    {
        $this->service = $service;
    }
    public function index()
    {
        $products = (object) $this->service->getAll();
        return view("userSite.cart", compact("products"));
    }
    public function add(Request $request)
    {
        if ($this->service->store($request) === null) {
            return redirect("product/" . $request->products_id)->with("failed", "invalid inputs");
        } else {
            return redirect("product/" . $request->products_id)->with("success", "product added to cart");
        }
    }
    public function edit(Request $request)
    {
        if ($this->service->edit($request) === null) {
            return redirect("cart")->with("failed", "invalid inputs");
        } else {
            return redirect("cart")->with("success", "product quantity edited");
        }
    }
    public function delete(Request $request)
    {
        if ($this->service->delete($request) === null) {
            return redirect("cart")->with("failed", "invalid inputs");
        } else {
            return redirect("cart")->with("success", "product deleted");
        }
    }
    public function deleteAll()
    {
        $this->service->deleteAll();
        return redirect("cart")->with("success", "products deleted");
    }
}
