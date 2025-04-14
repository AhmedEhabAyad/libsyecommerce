<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class products_sizes extends Model
{
    use HasFactory;
    protected $fillable = ["size"];
    protected $table = "products_sizes";
    public function product_color_size()
    {
        return $this->hasMany(Product_color_sizes::class);
    }
}
