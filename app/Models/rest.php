<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class rest extends Model
{
   protected $fillable = [
        'foodName','price','Quantity','description','isAvailable'
        ];

    public function orders() {
        return $this->hasMany(Order::class, 'food_id');
    }

    use HasFactory;
}
