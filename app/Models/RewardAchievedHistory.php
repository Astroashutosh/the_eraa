<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RewardAchievedHistory extends Model
{
    use HasFactory;
    protected $table='reward_achieved_history';

    protected $guarded = ['id'];
}
