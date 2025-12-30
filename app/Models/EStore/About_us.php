<?php

namespace App\Models\EStore;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class About_us extends Model
{
    use HasFactory;
     protected $table = 'about_us';
      protected $fillable = [
        'image',
        'heading',
        'sub_heading',
        'description',
        'descriptionn',
    ];
}
