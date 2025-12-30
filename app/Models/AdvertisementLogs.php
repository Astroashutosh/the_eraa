<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdvertisementLogs extends Model
{
    use HasFactory;
     protected $table='advertisement_log';
      protected $guarded = ['id'];
}
