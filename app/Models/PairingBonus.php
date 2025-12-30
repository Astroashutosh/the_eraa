<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PairingBonus extends Model
{
    use HasFactory;
     protected $table = 'paring_bonus_setting';
     protected $guarded = ['id'];
}
