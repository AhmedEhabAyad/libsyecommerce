<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class user_adresses extends Model
{
    use HasFactory;
    protected $fillable = ["user_id", "full_adress", "unit_number", "city"];
    protected $table = "user_adresses";
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function orders()
    {
        return $this->hasMany(orders::class);
    }
}
