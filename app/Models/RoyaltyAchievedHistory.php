<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoyaltyAchievedHistory extends Model
{
    use HasFactory;
    protected $table='royalty_achieved_history';
     protected $guarded = ['id'];
}
