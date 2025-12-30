<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GlobalPosition extends Model
{
    use HasFactory;
     protected $table = 'global_position';
      protected $guarded = ['id'];
      
}
