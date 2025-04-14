<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class cart extends Model
{
    protected $fillable = ["user_id", "products_id", "product_color_sizes_id", "quantity", "total_price"];
    protected $table = "cart";
    public function user()
    {
        return $this->belongsTo(user::class);
    }
    public function products()
    {
        return $this->belongsTo(products::class);
    }
    public function product_color_sizes()
    {
        return $this->belongsTo(product_color_sizes::class);
    }
}
