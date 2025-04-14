<?php

namespace App\Repositorties;

use App\Models\categories;

class categoryRepo implements reposInterface
{
    private $category;
    public function __construct(categories $category)
    {
        $this->category = $category;
    }
    // user functions
    public function getProducts($id)
    {
        return $this->category->with('products.images')->with("childrenProducts.images")->find($id);
    }
    public function getChildren($id)
    {
        return $this->category->with("children")->find($id);
    }
    // admin functions
    public function getParents()
    {
        return $this->category->where("parent_id", null)->get();
    }
    public function getAll()
    {
        return $this->category->paginate(20);
    }
    public function store($params)
    {
        $this->category->create($params);
    }
    public function getById($id)
    {
        return $this->category->find($id);
    }
    public function getWithProductsImg($id)
    {
        return ["category" => $this->category->with("images")->find($id), "children" => $this->getById($id)->children()->with("images")->get()];
    }
    public function editPost($id, $params)
    {
        return $this->getById($id)->update($params);
    }
    public function delete($id)
    {
        return $this->getById($id)->delete();
    }
}
