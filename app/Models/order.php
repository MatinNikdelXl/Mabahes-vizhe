<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class order extends Model
{
    protected $fillable=[
        'food_id',
        'karbar_id',
    ];

    public function karbar() {
        return $this->belongsTo(karbar::class, 'karbar_id');
    }

    public function rest() {
        return $this->belongsTo(rest::class, 'food_id');
    }

    use HasFactory;
}
