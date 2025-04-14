<?php

namespace App\Http\Controllers\userSite;

use App\Http\Controllers\Controller;
use App\Services\categoryService;
use App\Services\productsService;
use Illuminate\Http\Request;

class productsController extends Controller
{
    private $category;
    private $product;
    public function __construct(categoryService $categoryService, productsService $productsService)
    {
        $this->category = $categoryService;
        $this->product = $productsService;
    }
    public function index()
    {
        $categories = $this->category->getParents();
        return view("userSite.home", compact("categories"));
    }
    public function getByCategory($id)
    {
        if ($this->category->checkIfExist($id) === false) {
            return redirect("/home");
        }
        $data = $this->category->getProducts($id);
        return view("userSite.products", compact("data"));
    }
    public function getProduct($id)
    {
        if ($this->product->checkIfExist($id) === false) {
            return redirect("/home");
        }
        $data = $this->product->getProductWithChilds($id);
        return view("userSite.product", compact("data"));
    }
}
