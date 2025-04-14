<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class order_details extends Model
{
    use HasFactory;
    protected $fillable = ["order_id", "products_id", "product_color_size_id", "quantity", "price", "is_stock_deducted"];
    protected $table = "order_details";
    public function order()
    {
        return $this->belongsTo(orders::class);
    }
    public function product()
    {
        return $this->belongsTo(products::class, "products_id");
    }
    public function productColorSize()
    {
        return $this->belongsTo(product_color_sizes::class);
    }
}
