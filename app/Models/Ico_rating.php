<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ico_rating extends Model
{
    use HasFactory;
     protected $table = 'ico_rating';
      protected $fillable = [
        
        'image',
        'rating',
        
    ];
}