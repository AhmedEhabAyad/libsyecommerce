<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;
use App\Services\categoryService;
use App\Services\productsColorsService;
use App\Services\productsService;
use App\Services\productsSizesService;
use Illuminate\Http\Request;
use SebastianBergmann\CodeCoverage\Report\Html\Dashboard;

class productsController extends Controller
{
    private $service;
    private $categories;
    private $colors;
    private $sizes;
    public function __construct(productsService $productsService, categoryService $categoryService, productsColorsService $colorService, productsSizesService $sizeService)
    {
        $this->service = $productsService;
        $this->categories = $categoryService;
        $this->colors = $colorService;
        $this->sizes = $sizeService;
    }
    public function index()
    {
        $products = $this->service->getAll();
        return view("dashboard.products.products", compact("products"));
    }
    public function add()
    {
        $categories = $this->categories->getAll();
        return view("dashboard.products.add", compact("categories"));
    }
    public function addPost(Request $request)
    {
        $id = $this->service->store($request);
        return redirect("dashboard/products/colorsize/$id");
    }
    public function colorSizePage($id)
    {
        if ($this->service->checkIfExist($id) === false) {
            return redirect("dashboard/products");
        }
        $colors = $this->colors->getAll();
        $sizes = $this->sizes->getAll();
        return view("dashboard.products.colorsSizes", compact("colors", "sizes", "id"));
    }
    public function addColorSize(Request $request)
    {
        $add = $this->service->addColorSize($request);
        if ($add === "color is exist") {
            return back()->withErrors($add);
        }
        return back()->with("success", "color and sizes saved");
    }
    public function edit($id)
    {
        $product = $this->service->edit($id);
        $categories = $this->categories->getAll();
        return view("dashboard.products.edit", compact("product", "categories"));
    }
    public function editPost(Request $request)
    {
        $this->service->editPost($request);
        return redirect("dashboard/products")->with("success", "product edited successfully");
    }
    public function delete($id)
    {
        $this->service->delete($id);
        return redirect("dashboard/products")->with("success", "product deleted successfully");
    }
}