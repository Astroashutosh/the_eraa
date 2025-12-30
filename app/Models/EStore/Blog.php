<?php

namespace App\Models\EStore;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    use HasFactory;
     protected $table = 'blog';
      protected $fillable = [
        
        'heading',
        'image',
        'description',
    ];
}
