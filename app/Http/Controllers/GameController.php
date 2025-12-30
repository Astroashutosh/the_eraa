<?php

namespace App\Http\Controllers;

use App\Models\GameSetiing;
use App\Models\Income;
use App\Models\StakeGameHistory;
use App\Models\Transaction;
use App\Models\UserWallet;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\WithdrawTransaction;
use Yajra\DataTables\Facades\DataTables;


class GameController extends Controller
{
  public function stake()
  {
    $data['page_title'] = 'Stake Game';
    $data['user_wallet'] = UserWallet::where('user_id', Auth::user()->id)->first();
    $data['game_setting'] = GameSetiing::all();
    if ($last_stake = StakeGameHistory::where('user_id', Auth::user()->id)->orderBy('id', 'desc')->first()) {
      $data['last_stake'] = $last_stake->status;
    } else {
      $data['last_stake'] = 2;
    }


    $data['total_bets'] = StakeGameHistory::where('user_id', Auth::user()->id)->count();
    return view('manage.user.stake_game.index', $data);
  }


 
  public function place_bet(Request $request)
  {
    $validator = Validator::make($request->all(), [
      'amount' => ['required', 'numeric', 'min:1'],
      'game_id' => ['required']
    ]);

    if ($validator->fails()) {
      return response()->json([
        'status' => '422',
        'msg' => $validator->errors()->first(),
      ], 422);
    }
    $status = 422;
    $msg = 'Something went wrong';
    $user_id = Auth::user()->id;
    $user_wallet = UserWallet::where('user_id', $user_id)->first();
    $amount = $request->amount;
    if ($last_stake = StakeGameHistory::where('user_id', $user_id)->orderBy('id', 'desc')->first()) {
      if ($last_stake->status == 0) {
        return response()->json([
          'status' => '201',
          'msg' => 'You have already placed bet'
        ]);
      }
    }
    if ($user_wallet->deposit_wallet < $amount && $request->wallet == 'deposit_wallet') {
      $msg = 'Deposit Wallet Balance is low';
    }elseif($user_wallet->game_deposit_wallet < $amount && $request->wallet == 'game_deposit_wallet'){
        $msg = 'Free Token Wallet Balance is low';
    } elseif ($user_wallet->game_wallet < $amount && $request->wallet == 'game_wallet') {
      $msg = 'Game Wallet Balance is low';
    } else {
      //  DB::enableQueryLog();
      $data =  array_fill(0, 25, null);
      $save =   StakeGameHistory::create([
        'wallet'=>$request->wallet,
        'user_id' => Auth::user()->id,
        'bet_amount' => $amount,
        'game_id' => $request->game_id,
        'data' => json_encode($data)
      ]);
      //  dd(DB::getQueryLog());
      if ($request->wallet == 'deposit_wallet') {
        $user_wallet->deposit_wallet -= $amount;
            $adminWallet=UserWallet::find(1);
            $adminWallet->game_deposit_wallet+=$amount;
            $adminWallet->save(); 
      } elseif($request->wallet == 'game_deposit_wallet') {
         $user_wallet->game_deposit_wallet -= $amount;
      }else{
        $user_wallet->game_wallet -= $amount;
      }

      $user_wallet->save();

      if ($save) {
        $status = 200;
        $msg = 'Bet Placed Successfully';
      }
    }

    $total_bets = StakeGameHistory::where('user_id', Auth::user()->id)->count();

    return response()->json([
      'status' => $status,
      'msg' => $msg,
      'data' => $user_wallet,
      'total_bets' => $total_bets
    ]);
  }


  public function open_box(Request $request)
  {

    $validator = Validator::make($request->all(), [
      'box_index' => ['required', 'numeric'],
      'box_status' => ['required'],
    ]);

    if ($validator->fails()) {
      return response()->json([
        'status' => '422',
        'msg' => $validator->errors()->first(),
      ], 422);
    }
 $admin_profit_voilation=false;
    $user_id = Auth::user()->id;
    if ($last_stake = StakeGameHistory::where('user_id', $user_id)->orderBy('id', 'desc')->first()) {
      if ($last_stake->status == 0) {
        $game = $last_stake->getStakeGameHistory;
        $data = json_decode($last_stake->data);

        if ($request->box_status == 'gems') {

          $countOpenBoxes = count(array_filter($data, 'is_numeric')) + 1;
          // $total_sum_x=($countOpenBoxes/2)*((2*$game->profit)+(($countOpenBoxes-1)*$game->profit));
          $total_sum_x = $countOpenBoxes * $game->profit;
          $payout = $last_stake->bet_amount + ($last_stake->bet_amount * $total_sum_x);


 // Administrator profit voilation check
                          $adminWallet=UserWallet::find(1);
                          $maximum_all_users_can_earn=$adminWallet->game_deposit_wallet*((100-general()->minimum_game_profit_margin)/100);
                        //  dd($maximum_all_users_can_earn);
                                if(($adminWallet->game_wallet+$payout)>$maximum_all_users_can_earn){
                                        $data[$request->box_index] = 0;
                                        $last_stake->multiplier = 0;
                                        $last_stake->payout = 0;
                                        $last_stake->profit = 0;
                                        $last_stake->data = json_encode($data);
                                        $last_stake->status = '1';
                                        $last_stake->winning_status = 'lose';
                                        $last_stake->save();

                                        $userWallet = UserWallet::where('user_id', $user_id)->first();
                                        $trans_id = 'LOS' . rand(100000, 999999);
                                        Transaction::create([
                                          'user_id' => $user_id,
                                          'trans_id' => $trans_id,
                                          'description' => 'You lose Game #' . $trans_id,
                                          'amount' => 0,
                                          'new_balance' => $userWallet->game_wallet,
                                          'type' => 'bet_lose',
                                          'income_id' => $last_stake->id,
                                        ]);
                                         $admin_profit_voilation=true;

                                          $last_stake['multiplier'] = 1 + $last_stake['multiplier'];
                                        

                                          return response()->json([
                                            'status' => '200',
                                            'msg' => 'Action Performed',
                                            'data' => $last_stake,
                                            'admin_profit_voilation'=>$admin_profit_voilation
                                          ]);

                                  }
    // Administrator profit voilation check




          $profit = $payout - $last_stake->bet_amount;
          $data[$request->box_index] = round($total_sum_x, 2);
          $last_stake->multiplier = $total_sum_x;
          $last_stake->payout = $payout;
          $last_stake->profit = $profit;
          $last_stake->data = json_encode($data);
          //dd($last_stake->data);
          $last_stake->save();
        } else {
          $data[$request->box_index] = 0;
          $last_stake->multiplier = 0;
          $last_stake->payout = 0;
          $last_stake->profit = 0;
          $last_stake->data = json_encode($data);
          $last_stake->status = '1';
          $last_stake->winning_status = 'lose';
          $last_stake->save();


          $userWallet = UserWallet::where('user_id', $user_id)->first();

          $trans_id = 'LOS' . rand(100000, 999999);
          Transaction::create([
            'user_id' => $user_id,
            'trans_id' => $trans_id,
            'description' => 'You lose Game #' . $trans_id,
            'amount' => 0,
            'new_balance' => $userWallet->game_wallet,
            'type' => 'bet_lose',
            'income_id' => $last_stake->id,
          ]);
        }
        $last_stake['multiplier'] = 1 + $last_stake['multiplier'];
         
        return response()->json([
          'status' => '200',
          'msg' => 'Action Performed',
          'data' => $last_stake,
          'admin_profit_voilation'=>$admin_profit_voilation
        ]);
      }
    }


    return response()->json([
      'status' => '201',
      'msg' => 'You have not placed bet yet.'
    ]);
  }


  public function get_last_stake(Request $request)
  {

    $status = 201;
    $msg = 'Something went wrong';

    if ($last_stake = StakeGameHistory::where('user_id', Auth::user()->id)->orderBy('id', 'desc')->first()) {
      if ($last_stake->status == 0) {

        return response()->json([
          'status' => '200',
          'msg' => 'Data fetched successfully',
          'data' => $last_stake
        ]);
      } else {
        $msg = 'Last Stake Completed';
      }
    } else {
      $msg = 'Data not found';
    }
    return response()->json([
      'status' => '201',
      'msg' => 'Something went wrong'
    ]);
  }


  public function cashout(Request $request)
  {


    $status = 201;
    $msg = 'Something went wrong';
    $user_id = Auth::user()->id;
    if ($last_stake = StakeGameHistory::where('user_id', $user_id)->orderBy('id', 'desc')->first()) {
      if ($last_stake->status == 0) {
        $payout = $last_stake->payout;
        if ($payout > 0) {

          $save =   Income::create([
            'user_id' => $user_id,
            'amount' => $payout,
            'purchase_id' => $last_stake->id,
            'description' => 'Cashout Bet Amount',
            'type' => 'cashout'
          ]);

          $last_stake->status = '1';
          $last_stake->winning_status = 'cashout';
          $last_stake->save();

          UserWallet::where('user_id', $user_id)->increment('game_wallet', $payout);
          $userWallet = UserWallet::where('user_id', $user_id)->first();



          //for admin
          UserWallet::where('user_id', 1)->increment('game_wallet', $payout);
            //for admin


          $trans_id = 'CSH' . rand(100000, 999999);
          Transaction::create([
            'user_id' => $user_id,
            'trans_id' => $trans_id,
            'description' => 'Cashout Bet Amount #' . $trans_id,
            'amount' => $payout,
            'new_balance' => $userWallet->game_wallet,
            'type' => 'cashout',
            'income_id' => $save->id,
          ]);
          return response()->json([
            'status' => '200',
            'msg' => 'Cashout Successfully',
            'data' => $last_stake,
            'wallet' => $userWallet

          ]);
        }
      }
    }

    return response()->json([
      'status' => $status,
      'msg' => $msg
    ]);
  }



  public function ajax_game_history(Request $request)
  {
    $query = StakeGameHistory::query();

    if ($request->type === 'my') {
      $query->where('user_id', Auth::id());
    }

    $list = $query->orderBy('created_at', 'desc');

    return DataTables::of($list)
      ->addIndexColumn()
      ->addColumn('winning_status', function ($row) {
        if ($row->winning_status === 'cashout') {
          return '<span class="status-icon" data-type="cashout"></span>';
        } elseif ($row->winning_status === 'lose') {
          return '<span class="status-icon" data-type="lose"></span>';
        } else {
          return '<span class="status-icon" data-type="pending"></span>';
        }
      })
      ->addColumn('date', fn($row) => dateFormat($row->created_at))
      ->addColumn('bet_amount', fn($row) => $row->bet_amount)
      ->addColumn('multiplier', function($row){

        if($row->multiplier<=0)
        {
        return number_format($row->multiplier,2) . 'x';
        } else{
        return number_format(1+$row->multiplier,2) . 'x';
        }       
  


      }) 
      ->addColumn('payout', function ($row) {
        $payout = $row->payout;

        if ($row->winning_status === 'cashout') {

          return '<span style="color:#ebbf47;">' . $payout . '</span> ';
        } elseif ($row->winning_status === 'lose') {

          return $payout;
        } else {
          return $payout;
        }
      })
      ->rawColumns(['winning_status', 'payout'])
      ->make(true);
  }
}
