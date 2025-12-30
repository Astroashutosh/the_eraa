<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanyTurnover extends Model
{
    use HasFactory;

      protected $table='company_turnover';
      protected $guarded = ['id'];
}
