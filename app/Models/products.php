<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class products extends Model
{
    use HasFactory;
    protected $fillable = ["name", "description", "price", "discount_price", "category_id"];
    protected $table = "products";
    public function category()
    {
        return $this->belongsTo(categories::class, "category_id");
    }
    public function product_color_size()
    {
        return $this->hasMany(product_color_sizes::class, "product_id");
    }
    public function images()
    {
        return $this->hasMany(product_images::class);
    }
    public function cart()
    {
        return $this->hasMany(cart::class);
    }
    public function orders()
    {
        return $this->hasMany(order_details::class, "products_id");
    }
}
