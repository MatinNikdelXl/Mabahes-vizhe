<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Package extends Model
{
    protected $fillable =
    [
        'sender',
        'receiver',
        'address',
        'phone',
        'transfer_type',
        'weight'
    ];




    use HasApiTokens,HasFactory;
}
