<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserMonthlyBusiness extends Model
{
    use HasFactory;
    protected $table='user_monthly_business';
    protected $guarded = ['id'];
    
}
