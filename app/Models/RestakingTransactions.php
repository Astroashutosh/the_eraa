<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RestakingTransactions extends Model
{
    use HasFactory;
    protected $table='restaking_transactions';
    protected $guarded = ['id'];
}
