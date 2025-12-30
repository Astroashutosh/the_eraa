<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Restaking extends Model
{
    use HasFactory;
    protected $table = 'restaking';
    protected $fillable = ['id'];
}
