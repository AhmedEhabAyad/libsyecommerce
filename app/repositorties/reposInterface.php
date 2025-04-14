<?php

namespace App\Repositorties;

interface reposInterface
{
  public function getAll();
  public function store($request);
  public function getById($id);
  public function editPost($id, $params);
  public function delete($id);
}
