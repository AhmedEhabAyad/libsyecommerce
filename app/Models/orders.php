<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class orders extends Model
{
    use HasFactory;
    protected $fillable = ["user_id", "user_adresses_id", "status", "payment_status", "payment_id", "num_of_products", "total_price"];
    protected $table = "orders";
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function adress()
    {
        return $this->belongsTo(user_adresses::class, "user_adresses_id");
    }
    public function details()
    {
        return $this->hasMany(order_details::class, "order_id");
    }
}
