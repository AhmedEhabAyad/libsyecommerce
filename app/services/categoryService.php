<?php

namespace App\Services;

use App\Repositorties\categoryRepo;
use App\Utils\ImageUpload;

class categoryService
{
    private $repo;
    public function __construct(categoryRepo $repo)
    {
        $this->repo = $repo;
    }
    public function getProducts($id)
    {
        $arr = $this->repo->getProducts($id);
        return (object)[
            "products" => [...$arr->products, ...$arr->childrenProducts],
            "categories" => $this->repo->getChildren($id)->children
        ];
    }
    public function getParents()
    {
        return $this->repo->getParents();
    }
    public function getAll()
    {
        return $this->repo->getAll();
    }
    public function checkIfExist($id)
    {
        $category = $this->repo->getById($id);
        if ($category === null) {
            return false;
        } else {
            return true;
        }
    }
    public function store($request)
    {
        $val = $request->validate([
            "name" => "required|unique:categories,name|max:255",
            "image" => "required|image|mimes:jpeg,png,jpg,gif,svg|max:2048",
            "parent_id" => "nullable|exists:categories,id"
        ]);
        $image = ImageUpload::uploadImageStorage("category", $request->image);
        $data = [
            "name" => $request->name,
            "image" => $image,
            "parent_id" => $request->parent_id
        ];
        return $this->repo->store($data);
    }
    public function edit($id)
    {
        return $this->repo->getById($id);
    }
    public function editPost($request)
    {
        $val = $request->validate([
            "name" => "nullable|unique:categories,name," . $request->id . "|max:255",
            "image" => "nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048",
            "section" => "nullable|exists:categories,id"
        ]);
        $params = [
            "name" => $request->name,
            "parent_id" => $request->parent_id
        ];
        if (isset($request->image)) {
            $params["image"] = ImageUpload::uploadImageStorage("category", $request->image);
        }
        return $this->repo->editPost($request->id, $params);
    }
    public function delete($request)
    {
        $val = $request->validate([
            "id" => "exists:categories,id"
        ]);
        $imgs = $this->repo->getWithProductsImg($request->id);
        foreach ($imgs["category"]->images as $img) {
            ImageUpload::deleteImageStorage($img->image);
        }
        foreach ($imgs["children"] as $children) {
            foreach ($children->images as $img) {
                ImageUpload::deleteImageStorage($img->image);
            }
        }
        ImageUpload::deleteImageStorage(($this->repo->getById($request->id))->image);
        return $this->repo->delete($request->id);
    }
}
