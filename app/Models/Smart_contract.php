<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Smart_contract extends Model
{
    use HasFactory;
     protected $table = 'smart_contract';
      protected $fillable = [
        
        'heading',
        'sub_heading',
        'description',
        'descriptions',
        'sub_heading_1',
        'description_1',
         'sub_heading_2',
        'description_2', 
        'sub_heading_3',
        'description_3',

    ];
}
