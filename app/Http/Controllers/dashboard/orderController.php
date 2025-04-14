<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;
use App\Services\orderService;
use Illuminate\Http\Request;

class orderController extends Controller
{
    private $service;
    public function __construct(orderService $service)
    {
        $this->service = $service;
    }
    public function index()
    {
        $orders = $this->service->getAll();
        return view("dashboard.orders", compact("orders"));
    }
    public function otherOrders()
    {
        $orders = $this->service->otherOrders();
        return view("dashboard.otherOrders", compact("orders"));
    }
    public function delivered(Request $request)
    {
        $this->service->delivered($request);
        return redirect("dashboard/orders");
    }
}
