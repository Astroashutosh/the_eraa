<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfileUpdateHistory extends Model
{
    protected $table = 'profile_update_history';

    protected $primaryKey = 'id';

    public $timestamps = false; // because you're using INT instead of datetime for timestamps

    protected $fillable = [
        'user_id',
        'remark',
        'email',
        'phone',
        'wallet_address',
     
    ];
}
