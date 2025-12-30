<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserWallet extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

       protected $casts = [
    'withdrawl_wallet' => 'decimal:2',
    'deposit_wallet'=>'decimal:2',
     'game_wallet'=>'decimal:2',
     'game_deposit_wallet'=>'decimal:2',
    
   ];
}
