<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WalletTransferLog extends Model
{
    use HasFactory;
     protected $table = 'wallet_transfer_log';
     protected $guarded = ['id'];
}
