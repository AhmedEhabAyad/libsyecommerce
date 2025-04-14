<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class products_colors extends Model
{
    use HasFactory;
    protected $fillable = ["color"];
    protected $table = "products_colors";
    public function product_color_size()
    {
        return $this->hasMany(product_color_sizes::class);
    }
}
