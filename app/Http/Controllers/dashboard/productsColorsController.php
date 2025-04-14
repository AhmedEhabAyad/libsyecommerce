<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\services\productsColorsService;

class productsColorsController extends Controller
{
    private $service;
    public function __construct(productsColorsService $service)
    {
        $this->service = $service;
    }
    public function index()
    {
        $colors = $this->service->getAll();
        return view("dashboard.colors", compact("colors"));
    }
    public function add(Request $request)
    {
        $this->service->store($request);
        return redirect("dashboard/colors")->with("success", "color added successfully");
    }
    public function delete(Request $request)
    {
        $this->service->delete($request);
        return redirect("dashboard/colors")->with("success", "color deleted successfully");
    }
}
