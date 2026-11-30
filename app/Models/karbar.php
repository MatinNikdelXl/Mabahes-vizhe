<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class karbar extends Model
{
   protected $fillable=['name','phone','address'];

    public function orders() {
        return $this->hasMany(Order::class, 'karbar_id');
    }

    use HasFactory;
}
