<?php



namespace App\Models;



use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;



class StakeGameHistory extends Model

{

    use HasFactory;

     protected $table = 'stake_game_history';

      protected $guarded = ['id'];

      protected $casts = [
    'multiplier' => 'decimal:2',
    'profit'=>'decimal:4',
    'payout'=>'decimal:4',
   ];

      public function getStakeGameHistory()
{
    return $this->belongsTo(GameSetiing::class, 'game_id', 'id');
}

}