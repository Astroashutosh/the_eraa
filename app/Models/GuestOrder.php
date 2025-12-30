<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\EStore\Order;

class GuestOrder extends Model
{
    use HasFactory;
      protected $guarded = ['id'];

 
}
