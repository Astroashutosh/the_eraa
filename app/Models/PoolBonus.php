<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PoolBonus extends Model
{
    use HasFactory;

    protected $table = 'pool_bonus';

      protected $guarded = ['id'];
}
