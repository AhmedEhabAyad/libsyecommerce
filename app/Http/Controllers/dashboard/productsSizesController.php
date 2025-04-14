<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;
use App\Services\productsSizesService;
use Illuminate\Http\Request;

class productsSizesController extends Controller
{
    private $service;
    public function __construct(productsSizesService $service)
    {
        $this->service = $service;
    }
    public function index()
    {
        $sizes = $this->service->getAll();
        return view("dashboard.sizes", compact("sizes"));
    }
    public function add(Request $request)
    {
        $this->service->store($request);
        return redirect("dashboard/sizes")->with("success", "size added successfully");
    }
    public function delete(Request $request)
    {
        $this->service->delete($request);
        return redirect("dashboard/sizes")->with("success", "size deleted successfully");
    }
}
