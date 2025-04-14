<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class categories extends Model
{
    use HasFactory;
    protected $fillable = ["name", "image", "parent_id"];
    protected $table = "categories";
    public function children()
    {
        return $this->hasMany(categories::class, "parent_id");
    }
    public function parent()
    {
        return $this->belongsTo(self::class, 'parent_id', 'id');
    }
    public function products()
    {
        return $this->hasMany(products::class, "category_id");
    }
    public function childrenProducts()
    {
        return $this->hasManyThrough(products::class, categories::class, "parent_id", "category_id");
    }
    public function images()
    {
        return $this->hasManyThrough(product_images::class, products::class, "category_id", "products_id");
    }
}
