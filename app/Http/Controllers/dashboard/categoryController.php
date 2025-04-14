<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;
use App\Services\categoryService;
use App\Models\categories;
use Illuminate\Http\Request;

class categoryController extends Controller
{
    private $service;
    public function __construct(categoryService $categoryService)
    {
        $this->service = $categoryService;
    }
    public function index()
    {
        $parents = $this->service->getParents();
        $all = $this->service->getAll();
        return view("dashboard.category", compact("parents", "all"));
    }
    public function add(Request $request)
    {
        $this->service->store($request);
        return redirect("dashboard/category")->with("success", "category added successfully");
    }
    public function edit($id)
    {
        $cat = $this->service->edit($id);
        $parents = $this->service->getParents();
        return view("dashboard.editCategory", compact("cat", "parents"));
    }
    public function editPost(Request $request)
    {
        $this->service->editPost($request);
        return redirect("dashboard/category")->with("success", "category updated successfully");;
    }
    public function delete(Request $request)
    {
        $this->service->delete($request);
        return redirect("dashboard/category")->with("success", "category deleted successfully");
    }
}
