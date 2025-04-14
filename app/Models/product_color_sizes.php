<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class product_color_sizes extends Model
{
    use HasFactory;
    protected $fillable = ["product_id", "products_size_id", "products_color_id", "quantity"];
    protected $table = "product_color_sizes";
    public function cart()
    {
        $this->hasOne(cart::class);
    }
    public function products()
    {
        return $this->belongsTo(products::class);
    }
    public function products_colors()
    {
        return $this->belongsTo(Products_colors::class, "products_color_id", "id");
    }
    public function products_sizes()
    {
        return $this->belongsTo(Products_sizes::class, "products_size_id", "id");
    }
}
