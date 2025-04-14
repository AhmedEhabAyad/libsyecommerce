<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class product_images extends Model
{
    use HasFactory;
    protected $fillable = ["image", "products_id"];
    protected $table = "product_images";
    public function product_color_size()
    {
        return $this->belongsTo(products::class);
    }
}
