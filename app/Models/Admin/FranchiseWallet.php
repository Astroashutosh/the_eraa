<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FranchiseWallet extends Model
{
    use HasFactory;
     protected $table = 'franchise_wallets';
      protected $guarded = ['id'];
}