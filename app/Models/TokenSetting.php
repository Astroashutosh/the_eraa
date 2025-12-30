<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TokenSetting extends Model
{
    use HasFactory;
    protected $table = 'token_setting';
    protected $guarded = ['id'];
}
