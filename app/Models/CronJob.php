<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use DB;
use App\Models\LendingLog;
use App\Models\EStore\Order;
use App\Models\User;
use App\Models\UserMonthlyBusiness;
use App\Models\RewardAchievedHistory;

class CronJob extends Model
{
  use HasFactory;
  protected $guarded = ['id'];
  protected $table = 'cron_jobs';





  public static  function RewardJobs()
  {
    // echo date('w');die;

    $general = General::first();
    $cdate = Carbon::today();
    // echo $cdate;die;
    //$cdate='2024-03-13';
    //where('status',1)->where('next_time', '>', Carbon::now())->
    // CronJob::create(['description'=>'DailyRoiJobs job executed']);

    $user = User::where(['status' => 1])->where('package_id', '>', 3)->get();
    //print_r($lend->count());die;

    $sixMonthsAgo = date('Y-m-d', strtotime('-6 months'));
    $twelveMonthsAgo = date('Y-m-d', strtotime('-12 months'));
    $eighteenMonthsAgo = date('Y-m-d', strtotime('-18 months'));
    $fortyeightMonthsAgo = date('Y-m-d', strtotime('-48 months'));
    foreach ($user as $data) {

      // Asian Trip Award Condition

      $umb_self_count_6ago = UserMonthlyBusiness::where('user_id', $data->id)->where('business_type', 'self')->where('business', '>=', 20)->whereDate('created_at', '>=', $sixMonthsAgo)->count();
      $umb_team_count_6ago = UserMonthlyBusiness::where('user_id', $data->id)->where('business_type', 'team')->where('business', '>=', 4500)->whereDate('created_at', '>=', $sixMonthsAgo)->count();
      $each_leg_condition = User::where('referral_id', $data->id)->where('status', 1)->where('self_team_total_business', '>=', 1500)->count();

      //    $each_leg_condition2 =UserMonthlyBusiness::join('users','user_monthly_business.user_id','users.id')->select('user_id', DB::raw('SUM(business) as sum'))->where('users.referral_id',$data->id)->where('users.status',1)->where('user_monthly_business.business','>=',1500)
      //    ->whereDate('user_monthly_business.created_at','>=',$sixMonthsAgo)->groupBy('user_id','month')->toSql();

      // dd($each_leg_condition2);
      $umb_team_count_18ago = UserMonthlyBusiness::where('user_id', $data->id)->where('business_type', 'team')->where('business', '>=', 4500)->whereDate('created_at', '>=', $eighteenMonthsAgo)->count();
      $umb_team_count_48ago = UserMonthlyBusiness::where('user_id', $data->id)->where('business_type', 'team')->where('business', '>=', 4500)->whereDate('created_at', '>=', $fortyeightMonthsAgo)->count();


      if ($umb_self_count_6ago >= 6 && $each_leg_condition >= 3) {

        if ($umb_team_count_6ago >= 6 || $umb_team_count_18ago >= 12 || $umb_team_count_48ago >= 20) {

          RewardAchievedHistory::create([
            'user_id' => $data->id,
            'award' => 'Asian Trip',
            'qualification' => 'Pearl',
            'points' => 3,

          ]);

          $trans_id = 'AW' . rand();
          Transaction::create([
            'user_id' => $data->id,
            'trans_id' => $trans_id,
            'description' => 'Award achieved :  Asian Trip',
            'type' => 'award',

          ]);
        }
      }

      // Asian Trip Award Condition End




      // Daimond Car Award Condition

      $umb_self_count_6ago = UserMonthlyBusiness::where('user_id', $data->id)->where('business_type', 'self')->where('business', '>=', 50)->whereDate('created_at', '>=', $sixMonthsAgo)->count();
      $umb_team_count_6ago = UserMonthlyBusiness::where('user_id', $data->id)->where('business_type', 'team')->where('business', '>=', 15000)->whereDate('created_at', '>=', $sixMonthsAgo)->count();


      if ($umb_self_count_6ago >= 6 && $umb_team_count_6ago >= 6 and $data->package_id >= 5) {

        $leg_7000 = User::where('referral_id', $data->id)->where('status', 1)->where('self_team_total_business', '>=', 7000)->first();
        if ($leg_7000) {
          $leg_2000 = User::where('referral_id', $data->id)->where('id', '<>', $leg_7000->id)->where('status', 1)->where('self_team_total_business', '>=', 2000)->first();
          if ($leg_2000) {
            $leg_500 = User::where('referral_id', $data->id)->where('id', '<>', $leg_7000->id)->where('id', '<>', $leg_2000->id)->where('status', 1)->where('self_team_total_business', '>=', 500)->first();

            if ($leg_500) {


              $other_1000 = User::where('referral_id', $data->id)->where('id', '<>', $leg_7000->id)->where('id', '<>', $leg_2000->id)->where('id', '<>', $leg_500->id)->where('status', 1)->sum('self_team_total_business');

              if ($other_1000 >= 1000) {


                RewardAchievedHistory::create([
                  'user_id' => $data->id,
                  'award' => 'Car',
                  'qualification' => 'Daimond',


                ]);

                $trans_id = 'AW' . rand();
                Transaction::create([
                  'user_id' => $data->id,
                  'trans_id' => $trans_id,
                  'description' => 'Award achieved :  Car',
                  'type' => 'award',

                ]);
              }
            }
          }
        }
      }

      // Daimond Car Award Condition End 




      // Daimond House Award Condition

      $umb_self_count_12ago = UserMonthlyBusiness::where('user_id', $data->id)->where('business_type', 'self')->where('business', '>=', 50)->whereDate('created_at', '>=', $twelveMonthsAgo)->count();
      $umb_team_count_12ago = UserMonthlyBusiness::where('user_id', $data->id)->where('business_type', 'team')->where('business', '>=', 15000)->whereDate('created_at', '>=', $twelveMonthsAgo)->count();

      if ($umb_self_count_12ago >= 12 && $umb_team_count_12ago >= 12 and  $data->package_id >= 5) {

        RewardAchievedHistory::create([
          'user_id' => $data->id,
          'award' => 'House',
          'qualification' => 'Daimond',


        ]);

        $trans_id = 'AW' . rand();
        Transaction::create([
          'user_id' => $data->id,
          'trans_id' => $trans_id,
          'description' => 'Award achieved :  House',
          'type' => 'award',

        ]);
      }

      // Daimond House Award Condition End 




      // Year End Award Condition


      $umb_team_count_12ago = UserMonthlyBusiness::where('user_id', $data->id)->where('business_type', 'team')->where('business', '>=', 6000)->whereDate('created_at', '>=', $twelveMonthsAgo)->count();

      if ($umb_team_count_12ago >= 12) {





        $leg_2500_1 = User::where('referral_id', $data->id)->where('status', 1)->where('self_team_total_business', '>=', 2500)->first();
        if ($leg_2500_1) {
          $leg_2500_2 = User::where('referral_id', $data->id)->where('id', '<>', $leg_2500_1->id)->where('status', 1)->where('self_team_total_business', '>=', 2500)->first();
          if ($leg_2500_2) {
            $leg_1000 = User::where('referral_id', $data->id)->where('id', '<>', $leg_2500_1->id)->where('id', '<>', $leg_2500_2->id)->where('status', 1)->where('self_team_total_business', '>=', 1000)->first();

            if ($leg_1000) {






              RewardAchievedHistory::create([
                'user_id' => $data->id,
                'award' => 'Year End Reward',
                'qualification' => 'Pearl OR Above',

                'points' => 2
              ]);

              $trans_id = 'AW' . rand();
              Transaction::create([
                'user_id' => $data->id,
                'trans_id' => $trans_id,
                'description' => 'Award achieved :  As determined by company',
                'type' => 'award',

              ]);
            }
          }
        }
      }

      // Year End Award Condition end 




    }
  }




  public static  function RoiJobs()
  {
    // echo date('w');die;

    $general = General::first();
    $cdate = Carbon::today();
    // echo $cdate;die;
    //$cdate='2024-03-13';
    //where('status',1)->where('next_time', '>', Carbon::now())->
    // CronJob::create(['description'=>'DailyRoiJobs job executed']);
    $lend = InvestmentLogs::where(['status' => 1])->get();
    $current_timestamp = time();
    //print_r($lend->count());die;
    foreach ($lend as $data) {
      $this_timestamp = strtotime($data->created_at);
      // $total_seconds_till_now=$current_timestamp-$this_timestamp;
      // $total_roi_till_now=$total_seconds_till_now*$data->roi;
      // $already_received_roi=$data->received_roi;
      $giveable_roi = $data->roi_amount;
       $receivable_amount=$giveable_roi;
       $user = User::find($data->user_id);
      if (isActiveAccount($data->user_id) == 1 and $user->is_block=='no') {


        if (!(RoiTransaction::where('user_id', $data->user_id)->where('type', 'roi')->where('investment_log_id', $data->id)->whereDate('created_at', $cdate)->exists())) {
          $userWallet = UserWallet::where('user_id', $data->user_id)->first();
          if (($userWallet->total_earning + $giveable_roi) > $userWallet->capping) {
            $giveable_roi = $userWallet->capping - $userWallet->total_earning;
            $admin_recieved=$receivable_amount-$giveable_roi;
            $trans_id = 'ROI' . rand();
            Transaction::create([
              'user_id' => $data->user_id,
              'trans_id' => $trans_id,
              'description' => 'Capping Completed(all)',
              'amount' => $giveable_roi,
              'receivable_amount'=>$receivable_amount,
              'admin_recieved'=>$admin_recieved,
              'income_id'=>$data->id,
              'type' => '_roi',
            ]);

           // $data->status = 2;
          }

          
     if (($data->received_amount + $giveable_roi) > $data->capping) {
            $giveable_roi = $data->capping - $data->received_amount;
            $admin_recieved=$receivable_amount-$giveable_roi;
            $trans_id = 'ROI' . rand();
            Transaction::create([
              'user_id' => $data->user_id,
              'trans_id' => $trans_id,
              'description' => 'Capping Completed(2x)',
              'amount' => $giveable_roi,
              'receivable_amount'=>$receivable_amount,
               'admin_recieved'=>$admin_recieved,
              'income_id'=>$data->id,
              'type' => '_roi',
            ]);
            $data->status = 2;
          }




          if ($giveable_roi > 0) {
            $new_balance = $userWallet->roi_wallet  += $giveable_roi;
            $userWallet->withdrawl_wallet  += $giveable_roi;
            $userWallet->total_earning  += $giveable_roi;

            $userWallet->save();
            $trans_id = 'ROI' . rand();
            $inc_save =  RoiTransaction::create([
              'user_id' => $data->user_id,
              'trans_id' => $trans_id,
              'investment_log_id' => $data->id,
              'description' => 'Daily Roi Received',
              'amount' => $giveable_roi,
              'type' => 'roi',
              'new_balance' => $new_balance,
              'created_at' =>  Carbon::now(),
              'updated_at' =>  Carbon::now()
            ]);
            Transaction::create([
              'user_id' => $data->user_id,
              'amount' => $giveable_roi,
                'receivable_amount'=>$receivable_amount,
              'trans_id' => $trans_id,
              'description' => 'Daily Roi Received',
              'type' => 'roi',

            ]);

            $data->received_amount += $giveable_roi;
             $data->send_times += 1;

          }


          $data->save();
        }

        // if(!empty($user['referral_id']))
        // {  
        //distribute_user_level_income($user['referral_id'],$user['id'],$roi_amount,$inc_save->id,0);
        // }
      }
    }
  }




  public static  function generateMonthlyPayoutJobs()
  {

    $general = General::first();
    $cdate = Carbon::today();
    $cdate = date('Y-m-d', strtotime('-1 day'));
    $year = date('Y', strtotime($cdate));
    $month = date('m', strtotime($cdate));
    $month_name = date('F', strtotime($cdate));

    // CronJob::create(['description'=>'generateMonthlyJobs job executed']);

    $wallets = UserWallet::where('balance', '>=', 0)->get();

    if ($wallets->count() > 0) {

      foreach ($wallets as $wallet) {

        $user  = User::find($wallet->user_id);
        $userPersnal = UserPersonalDetail::where('user_id', $wallet->user_id)->first();
        $available_balance = $wallet->balance;

        $total_fee = $available_balance * 0.05;
        $tds = $available_balance * 0.03;
        $amount = $available_balance - ($total_fee + $tds);
        $total_amount = $amount;

        if ($amount > 0 && $userPersnal->bank_status == 'verified') {

          $transaction_hash = rand();
          $bank_info['bank_username'] = $userPersnal->account_holder_name;
          $bank_info['bank_name'] = $userPersnal->bank_name;
          $bank_info['ifsc'] = $userPersnal->ifsc;
          $bank_info['branch'] = $userPersnal->bank_branch;
          $bank_info['account_no'] = $userPersnal->account_no;


          $withdraw = WithdrawTransaction::create([
            'amount' => $amount,
            'charge' => $total_fee,
            'tds' => $tds,
            'total_amount' => $total_amount,
            'method_name' => 'bank_transfer',
            'processing_time' => general()->processing_time,
            'status' => 0,
            'withdraw_id' => $transaction_hash,
            'bank_info' => json_encode($bank_info),
            'user_id' => $user->id,
          ]);

          if ($withdraw) {

            $userWallet = UserWallet::where('user_id', $wallet->user_id)->first();
            $new_balance = $userWallet->balance  = 0;
            $userWallet->save();

            Transaction::create([
              'user_id' => $withdraw->user_id,
              'trans_id' => $withdraw->withdraw_id,
              'description' => 'Payout generated for month ' . $month_name,
              'amount' => $total_amount,
              'new_balance' => $new_balance,
              'type' => 'withdraw',
              'charge' => $total_fee,
              'withdraw_wallet' => 'balance',
            ]);


            $message = " Congratulations! Your payout for month $month_name  generated.";
            //send_email($user['email'], 'Payout Generated' ,$user['first_name'].' '.$user['last_name'], $message);    


          }
        }
      }
    }
  }








  // update user rank
  public static function update_user_global_ranks()
  {
    //CronJob::create(['description'=>'update_user_global_ranks  job executed']);

    $min_pv = Rank::min('personal_pv');

    //$users=User::where(['status'=>1,'type'=>'user'])->where('team_bv','>=',$min_pv)->get();
    $users = User::where(['status' => 1, 'type' => 'user'])->get();
    if ($users->count() > 0) {
      foreach ($users as $user) {
        //$direct_users=User::where('referral_id',$user->id)->where('status',1)->count();

        $current_rank_id = $user->rank_id;
        $team_business = $user->team_bv + $user->team_business;
        $self_business = $user->self_bv + $user->self_business;
        $new_rank_id = $current_rank_id + 1;
        $rank = Rank::find($new_rank_id);
        $required_rankers_no = $rank->pre_rank_no;
        $rankers = 0;

        $old_rankers = 'yes';
        if ($rank->pre_rank_id > 0 && $rank->pre_rank_no > 0) {
          if (downRankers($user->id, $rank->pre_rank_id) == 'yes') {
            $old_rankers = 'yes';
          } else {
            $old_rankers = 'no';
          }

          /*$downlines=getDownlineChilds($user->id);
           unset($GLOBALS['my_binary_array']);  
          if(!empty($downlines))
           {
            $rankers=User::whereIn('id',$downlines)->where('rank_id',$rank->pre_rank_id)->count();   
           }
             && $rankers >=$required_rankers_no

           */
        }




        if (!empty($rank) &&  $self_business >= $rank->personal_pv  && isActiveAccount($user->id) == 1 && $old_rankers == 'yes' &&  $new_rank_id > $current_rank_id) {
          // echo $user->id."- $self_business >= $rank->personal_pv   && $new_rank_id > $current_rank_id <br>";


          $trans_id = 'RT' . rand();
          Transaction::create([
            'user_id' => $user->id,
            'trans_id' => $trans_id,
            'description' => "Your current rank  updated as " . $rank->rank_name . "  ",
            'amount' => 0,
            'new_balance' => $self_business,
            'income_id' => $new_rank_id,
            'type' => 'Rank',
          ]);
          $message = 'Your rank upgraded as  rank <b>' . $rank->rank_name . '</b>';
          // send_email($user['email'], 'Your Rank Updated', $user_name, $message);    
          $udata['rank_id'] = $rank->id;
          $update = User::where('id', $user->id)->update($udata);
        }
      }
    }
    return;
  }




  public static function getUserRewardId($user_id, $total_pv)
  {

    $reward_id = 0;

    $reward1 = Reward::find(1);
    $reward2 = Reward::find(2);
    $reward3 = Reward::find(3);
    $reward4 = Reward::find(4);
    $reward5 = Reward::find(5);
    $reward6 = Reward::find(6);
    $reward7 = Reward::find(7);
    $reward8 = Reward::find(8);


    if ($total_pv >= $reward8->personal_pv && downRankers($user_id, 7) == 'yes' && check3cyclesRegularAchieved($user_id, 7) == 'yes' && maintain_self_pv_monthly($user_id, $reward8->self_bv) == 'yes' && maintain3CycleGroupPV($user_id, $reward8->group_bv) == 'yes') {
      $reward_id = 8;
    } elseif ($total_pv >= $reward7->personal_pv && downRankers($user_id, 6) == 'yes' && check3cyclesRegularAchieved($user_id, 6) == 'yes' && maintain_self_pv_monthly($user_id, $reward7->self_bv) == 'yes'  && maintain3CycleGroupPV($user_id, $reward7->group_bv) == 'yes') {
      $reward_id = 7;
    } elseif ($total_pv >= $reward6->personal_pv && downRankers($user_id, 5) == 'yes' && check3cyclesRegularAchieved($user_id, 5) == 'yes' && maintain_self_pv_monthly($user_id, $reward6->self_bv) == 'yes'  && maintain3CycleGroupPV($user_id, $reward6->group_bv) == 'yes') {
      $reward_id = 6;
    } elseif ($total_pv >= $reward5->personal_pv && downRankers($user_id, 4) == 'yes' && check3cyclesRegularAchieved($user_id, 4) == 'yes'  && maintain_self_pv_monthly($user_id, $reward5->self_bv) == 'yes'  && maintain3CycleGroupPV($user_id, $reward5->group_bv) == 'yes') {
      $reward_id = 5;
    } elseif ($total_pv >= $reward4->personal_pv && downRankers($user_id, 3) == 'yes' && maintain_self_pv_monthly($user_id, $reward4->self_bv) == 'yes') {
      $reward_id = 4;
    } elseif ($total_pv >= $reward3->personal_pv && downRankers($user_id, 2) == 'yes' && maintain_self_pv_monthly($user_id, $reward3->self_bv) == 'yes') {
      $reward_id = 3;
    } elseif ($total_pv >= $reward2->personal_pv && downRankers($user_id, 1) == 'yes' && maintain_self_pv_yearly($user_id, $reward2->self_bv) == 'yes') {
      $reward_id = 2;
    } elseif ($total_pv >= $reward1->personal_pv && maintain_self_pv_yearly($user_id, $reward1->self_bv) == 'yes') {

      $legs = User::where('parent_id', $user_id)->get();

      if ($legs->count() == 2) {
        $uid1 = $legs[0]->id;
        $uid2 = $legs[1]->id;

        $upv1 = selfAllPV($uid1) + groupAllPV($uid1);
        $upv2 = selfAllPV($uid2) + groupAllPV($uid2);

        if ($upv1 >= $reward1->pre_rank && $upv2 >= $reward1->pre_rank) {
          $reward_id = 1;
        }
      }
    }




    return $reward_id;
  }






  public static function leadership_bonus_jobs()
  {




    // echo   check3cyclesRegularAchieved(2,2);






    $update = User::where('id', '>', 1)->update(['reward_id' => 0]);


    //$min_required_pv=500000;
    $min_required_pv = Reward::min('personal_pv');
    $cday = date('d');
    if ($cday >= 1 && $cday <= 15) {

      //$aspected_date=Carbon::now()->addMonths(1);
      $start_date = date('Y-m-01');
      $end_date = date('Y-m-15');
    } elseif ($cday >= 16 && $cday <= 31) {

      $start_date = date('Y-m-16');
      $end_date = date("Y-m-t");
    }
    //->where('package_id','>=',3)
    $users = User::where(['status' => 1, 'type' => 'user'])->where('package_id', '>=', 3)->get();

    if ($users->count() > 0) {
      foreach ($users as $user) {

        if (isActiveAccount($user->id) == 1) {
          $personal_pv = selfAllPV($user->id);
          //$group_pv=groupAllPV($user->id);
          if ($personal_pv >= $min_required_pv) {
            // echo "<br>  $user->id _ self - ";

            $reward_id = CronJob::getUserRewardId($user->id, $personal_pv);

            $eCount = LeadershipReward::where(['user_id' => $user->id])->whereDate('created_at', '>=', $start_date)
              ->whereDate('created_at', '<=', $end_date)->count();

            if ($reward_id > 0 && $eCount == 0) {

              $reward = Reward::find($reward_id);
              // echo "<br>  $user->id _ self - ".$reward->id;
              $rank = Rank::find($reward->rank_id);
              $re_data['user_id'] = $user->id;
              $re_data['reward_id'] = $reward_id;
              $re_data['reward_name'] = $rank->rank_name;
              $re_data['non_cash_incentive'] = $reward->non_cash_incentive;
              $re_data['cash_incentive'] = $reward->cash_incentive;
              $re_data['total_incentive'] = $reward->total_incentive;
              $re_data['reward_title'] = $reward->prize;
              $re_data['description'] = 'Leadership bonus received';
              $store = LeadershipReward::create($re_data);

              if ($store) {
                $user_data = User::find($user->id);
                $user_data->reward_id = $reward_id;
                $user_data->save();

                $pay_amount = $reward->cash_incentive;

                $userWallet = UserWallet::where('user_id', $user->id)->first();
                $userWallet->mastership_bonus  += $pay_amount;
                $new_balance = $userWallet->balance  += $pay_amount;
                $userWallet->save();

                $trans_id = 'LB' . rand();
                Transaction::create([
                  'user_id' => $user->id,
                  'trans_id' => $trans_id,
                  'description' => 'Leadership  bonus received',
                  'amount' => $pay_amount,
                  'new_balance' => $new_balance,
                  'type' => 'LeadershipBonus',
                  'income_id' => $store->id,
                ]);

                //$user_name=$user->first_name.' '.$user->last_name;
                // $message='You have received  '.general()->symbol.$pay_amount.' as reward bonus from his downline.';   
                //  send_email($user['email'], 'Level bonus Received ', $user_name, $message); 

              }
            }


            //echo "_ group - ".$group_pv;

          }
        }
      }
    }
  }



  public static function distribute_referal_and_level()
  {
    $today = date('Y-m-d');
    $before_7day = date('Y-m-d', strtotime('-7 days'));

    $lending_log = LendingLog::where('created_at', '<', $before_7day)->where('income_status', 'pending')->where('activated_by', '<>', 1)->whereNull('description')->get();
    $order = Order::where('created_at', '<', $before_7day)->where('income_status', 'pending')->get();

    foreach ($lending_log as $ll) {
      $user = User::find($ll->user_id);
      distributeReferralCommission($user->referral_id, $user->id, $ll->pv, $ll->id);

      LendingLog::where('id', $ll->id)->update(['income_status' => 'distributed']);
      Order::where('id', $ll->order_id)->update(['income_status' => 'distributed']);
    }



    foreach ($order as $o) {
      $user = User::find($o->user_id);
      distributeReferralCommissionBV($user->referral_id, $user->id, $o->total_pv, $o->id);
      Order::where('id', $o->id)->update(['income_status' => 'distributed']);
    }




    return;
  }


  public static function generate_matching_bonus()
  {
    $today = date('Y-m-d');
    $binary_commission = general()->binary_pair_commission;
     $per_day_binary_capping= general()->per_day_binary_capping;
  
    //GENERATE
    $ddaa = MemberExtra::where('left_bv', '>', 0)
      ->where('right_bv', '>', 0)
      ->whereNotIn('user_id', [1])
      ->get();


    if ($ddaa->count() > 0) {
      foreach ($ddaa as $data) {
        if(Income::where('type','B')->where('user_id',$data->user_id)->whereDate('created_at',$today)->exists()){  
          continue;
        }

        $lbv = $data->left_bv;
        $rbv = $data->right_bv;
        $lowest = ($lbv < $rbv) ? $lbv : $rbv;
        $matched_bv = $lowest;
        $bonus =  $matched_bv * $binary_commission;

      
        $user = User::where('id', $data->user_id)->first();
    
          $today_earning = Income::where('user_id', $user->id)->where('type', 'B')->whereDate('created_at', $today)->sum('amount');
          if($per_day_binary_capping > $today_earning){     //per day capping end
           $total=$today_earning+$bonus;
           if($total > $per_day_binary_capping)
            {
              $bonus=$per_day_binary_capping-$today_earning;
              $receivable_amount=$matched_bv * $binary_commission;
              $admin_recieved= $receivable_amount-$bonus;
          $trans_id = 'CAP' . rand();
              Transaction::create([
                    'user_id' => $data->user_id,
                    'trans_id' => $trans_id,
                    'description' => 'Per Day Capping  Completed during Binary Income generation',
                    'amount' => $bonus,
                    'receivable_amount'=>$receivable_amount,
                    'admin_recieved'=>$admin_recieved,
                    'type' => '_B',
                  ]);
            }


         if ($bonus > 0 && isActiveAccount($data->user_id) == 1 && $user->is_block='no') {
             $userWallet = UserWallet::where('user_id', $user->id)->first();
                 

          $nlbv = $data->left_bv - $matched_bv;
          $nrbv = $data->right_bv - $matched_bv;


          MemberExtra::where('user_id', $data->user_id)
            ->update(['left_bv' => $nlbv, 'right_bv' => $nrbv]);

          $userWallet = UserWallet::where('user_id', $data->user_id)->first();
          $userWallet->withdrawl_wallet = $userWallet->withdrawl_wallet + $bonus;
          $newbal = $userWallet->matching_wallet = $userWallet->matching_wallet + $bonus;
          $userWallet->total_earning = $userWallet->total_earning + $bonus;
          $user_b_update = $userWallet->save();
          $trans_id = 'MB' . rand();
          if ($user_b_update) {
            $save = Income::create([
              'user_id' => $data->user_id,
              'amount' => $bonus,
              'matched_bv' => $matched_bv,
              'left_business' => $lbv,
              'right_business' => $rbv,
              'left_carry' => $nlbv,
              'right_carry' => $nrbv,
              'description' => "Binary Income received",
              'type' => 'B'
            ]);
            Transaction::create([
              'user_id' => $data->user_id,
              'trans_id' => $trans_id,
              'description' => "Binary Income received",
              'amount' => $bonus,
              'new_balance' => $newbal,
              'income_id' => $save->id,
              'type' => 'B'
            ]);
          }
          }  
        }//per day capping end 


        // }   //direct condition end       
      }  //close capping


    }
    return true;
  }



  public static function generate_royalty_bonus()
  {

    $ddaa = MemberExtra::where('left_total_bv', '>=', 5000)
      ->where('right_total_bv', '>=', 5000)
      ->whereNotIn('user_id', [1])
      ->get();

    if ($ddaa->count() > 0) {

      foreach ($ddaa as $data) {

        $lbv = $data->left_total_bv;
        $rbv = $data->right_total_bv;
        $lowest = ($lbv < $rbv) ? $lbv : $rbv;
        $matched_bv = $lowest;

        $royalty_setting = RoyaltySetting::all();
        foreach ($royalty_setting as $rs) {
          if ($matched_bv >= $rs->matching_business) {

            if (!(RoyaltyAchievedHistory::where('user_id', $data->user_id)->where('royalty_id', $rs->id)->exists())) {
              $royaltyAchievedHistory = new RoyaltyAchievedHistory;
              $royaltyAchievedHistory->user_id = $data->user_id;
              $royaltyAchievedHistory->royalty_id = $rs->id;
              $royaltyAchievedHistory->left_business = $lbv;
              $royaltyAchievedHistory->right_business = $rbv;
              $royaltyAchievedHistory->save();

              $user = User::find($data->user_id);
              if ($user->royalty_id < $rs->id) {
                $user->royalty_id = $rs->id;
                $user->save();
              }
            }
          }
        }
      }


      //achieving part updation end 


      $royalty_users = User::where('royalty_id', '>', '0');
      if ($royalty_users->count() > 0) {

        $firstDayOfWeek = strtotime('monday this week');
        $first_day_of_week = date('Y-m-d', $firstDayOfWeek);
        $this_week_company_business = LendingLog::whereDate('created_at', '>=', $first_day_of_week)->sum('lend_amount');

        if ($this_week_company_business > 0) {
          $royalty_setting = RoyaltySetting::all();
          foreach ($royalty_setting as $rs) {

            $this_royalty_users = User::where('royalty_id', $rs->id);
            if ($this_royalty_users->count() > 0) {
              $this_royalty_total_income = $this_week_company_business * $rs->royalty / 100;
              $this_royalty_per_user_income = $this_royalty_total_income / $this_royalty_users->count();

              foreach ($this_royalty_users->get() as $ru) {   //main royalty distribution start 


                if (!(Income::where('type', 'royalty')->where('user_id', $ru->id)->whereYear('created_at', date('Y'))->where('week_number', date('W'))->exists())) {
                  $save = Income::create([
                    'user_id' => $ru->id,
                    'amount' => $this_royalty_per_user_income,
                    'matched_bv' => $rs->matching_business,
                    'description' => "Royalty bonus received",
                    'type' => 'royalty',
                    'level' => $rs->id,
                    'week_number' => date('W')
                  ]);


                  $userWallet = UserWallet::where('user_id', $ru->id)->first();
                  $newbal = $userWallet->withdrawl_wallet = $userWallet->withdrawl_wallet + $this_royalty_per_user_income;
                  $userWallet->royalty_wallet = $userWallet->royalty_wallet + $this_royalty_per_user_income;
                  $userWallet->total_earning = $userWallet->total_earning + $this_royalty_per_user_income;
                  $user_b_update = $userWallet->save();
                  $trans_id = 'ROY' . rand();

                  Transaction::create([
                    'user_id' => $ru->id,
                    'trans_id' => $trans_id,
                    'description' => "Royalty bonus received",
                    'amount' => $this_royalty_per_user_income,
                    'new_balance' => $newbal,
                    'income_id' => $save->id,
                    'type' => 'royalty'
                  ]);
                }
              } //main royalty distribution end 

            }  // royalty users exist

          }
        }
      }
    }
    return true;
  }



  public static function generate_milestone_bonus()
  {

    $today = date('Y-m-d');
    $ddaa = MemberExtra::where('left_total_bv', '>', 0)
      ->where('right_total_bv', '>', 0)
      ->whereNotIn('user_id', [1])
      ->get();
    if ($ddaa->count() > 0) {
      foreach ($ddaa as $data) {
        $milestone_bonus_setting = MilestoneBonusSetting::all();
        foreach ($milestone_bonus_setting as $mbs) {
          $lbv = $data->left_total_bv;
          $rbv = $data->right_total_bv;
          $lowest = ($lbv < $rbv) ? $lbv : $rbv;
          $matched_bv = $lowest;
          if ($matched_bv >= $mbs->matching_business) {
            $user = User::where('id', $data->user_id)->first();
            if ($mbs->one_time_bonus > 0 && isActiveAccount($data->user_id) == 1 && $user->is_block='no') {
              if (!(Income::where('user_id', $user->id)->where('type', 'milestone')->where('level', $mbs->id)->exists())) {
                $userWallet = UserWallet::where('user_id', $data->user_id)->first();
                $giveable_bonus = $mbs->one_time_bonus;
                if (($userWallet->total_earning + $giveable_bonus) > $userWallet->capping_5x) {
                  $giveable_bonus = $userWallet->capping_5x - $userWallet->total_earning;
                  $trans_id = 'ROI' . rand();
                  Transaction::create([
                    'user_id' => $data->id,
                    'trans_id' => $trans_id,
                    'description' => 'Capping 5x Completed during daily milestone income generation',
                    'amount' => $giveable_bonus,
                    'type' => 'capping_complete',
                  ]);
                }

                $userWallet->withdrawl_wallet = $userWallet->withdrawl_wallet + $giveable_bonus;
                $newbal = $userWallet->royalty_wallet = $userWallet->royalty_wallet + $giveable_bonus;
                $userWallet->total_earning = $userWallet->total_earning + $giveable_bonus;
                $user_b_update = $userWallet->save();
                $trans_id = 'MS' . rand();
                if ($user_b_update) {
                  $save = Income::create([
                    'user_id' => $data->user_id,
                    'amount' => $giveable_bonus,
                    'matched_bv' => $matched_bv,
                    'left_business' => $lbv,
                    'right_business' => $rbv,
                    'description' => "Milestone bonus received",
                    'type' => 'milestone',
                    'level' => $mbs->id,
                    'purchase_id' => $mbs->id
                  ]);
                  Transaction::create([
                    'user_id' => $data->user_id,
                    'trans_id' => $trans_id,
                    'description' => "Matching bonus received",
                    'amount' => $giveable_bonus,
                    'new_balance' => $newbal,
                    'income_id' => $save->id,
                    'type' => 'milestone'
                  ]);
                }
              }
            }
          }
        }
      }
    }

    self::generate_passive_bonus();
  
    return true;
  }



    public static function generate_passive_bonus()
   {
 
    $today = date('Y-m-d');
    $ddaa = MemberExtra::where('left_total_bv', '>', 0)
      ->where('right_total_bv', '>', 0)
      ->whereNotIn('user_id', [1])
      ->get();
    if ($ddaa->count() > 0) {
 //achievers updation start
      foreach ($ddaa as $data) {
        $passive_bonus_setting=PassiveBonusSetting::all();
        foreach($passive_bonus_setting as $pbs){
        $lbv = $data->left_total_bv;
        $rbv = $data->right_total_bv;
        $lowest = ($lbv < $rbv) ? $lbv : $rbv;
        $matched_bv = $lowest;
       if($matched_bv>=$pbs->matching_business){      
        $user = User::where('id', $data->user_id)->first();   
        if ($pbs->per_day_bonus>0 && isActiveAccount($data->user_id) == 1 && $user->is_block='no') {
          if(!(PassiveBonusAchievedHistory::where('user_id', $user->id)->where('passive_setting_id',$pbs->id)->exists())){
              $pbah=new PassiveBonusAchievedHistory;
              $pbah->user_id=$user->id;
              $pbah->passive_setting_id=$pbs->id;
              $pbah->left_business=$lbv;
              $pbah->right_business=$rbv;
              $pbah->per_day_bonus=$pbs->per_day_bonus;
              $pbah->days=$pbs->days;
              $pbah->save();
            if($user->passive_bonus<$pbs->per_day_bonus){
             $user->passive_bonus=$pbs->per_day_bonus;
             $user->passive_bonus_id=$pbs->id;
             $user->save();
            }
          }
         }
       }
    }
  }   
 //achievers updation end

//income distribution start
    $cdate = Carbon::today();
    $passive_achieved_history=PassiveBonusAchievedHistory::all();
     
    $current_timestamp = time();
    foreach ($passive_achieved_history as $data) {
   
      $giveable_bonus = $data->per_day_bonus;
        if (!(Income::where('user_id', $data->user_id)->where('level',$data->passive_setting_id)->where('type', 'daily_passive')->whereDate('created_at', $cdate)->exists())) {
          $userWallet = UserWallet::where('user_id', $data->user_id)->first();

            $user = User::where('id', $data->user_id)->first();   
            if(isActiveAccount($data->user_id) == 1 && $user->is_block='no'){
          if (($userWallet->total_earning + $giveable_bonus) > $userWallet->capping_5x) {
            $giveable_bonus = $userWallet->capping_5x - $userWallet->total_earning;
            $trans_id = 'ROI' . rand();
            Transaction::create([
              'user_id' => $data->user_id,
              'trans_id' => $trans_id,
              'description' => 'Capping 5x Completed during daily passive income generation',
              'amount' => $giveable_bonus,
              'type' => 'capping_complete',
            ]);
          }
        if ($giveable_bonus > 0) {  

         if($data->received_times<$data->days){
          $trans_id = 'DPB' . rand();
            $save = Income::create([
              'user_id' => $data->user_id,
              'amount' => $giveable_bonus ,
              'matched_bv' => $matched_bv,
              'left_business' => $lbv,
              'right_business' => $rbv,
              'description' => "Daily Passive bonus received",
              'type' => 'daily_passive',
              'level'=>$data->passive_setting_id,
              'purchase_id'=>$data->id
            ]);

          $userWallet->withdrawl_wallet = $userWallet->withdrawl_wallet + $giveable_bonus ;
          $newbal = $userWallet->passive_wallet = $userWallet->passive_wallet + $giveable_bonus;
          $userWallet->total_earning = $userWallet->total_earning + $giveable_bonus ;
          $user_b_update = $userWallet->save();
            Transaction::create([
              'user_id' => $data->user_id,
              'trans_id' => $trans_id,
              'description' => "Daily Passive bonus received",
              'amount' => $giveable_bonus,
              'new_balance' => $newbal,
              'income_id' => $save->id,
              'type' => 'daily_passive'
            ]);

            $data->received_times=$data->received_times+1;
            $data->save();
          }
          }
        }
      }
      
    }
//income distribution end
}
    return true;
  }






	public static function leadership_reward_generation()
	{

 //   dd('test');
		$royalty_plan = RoyaltyPlan::all();
    
		foreach ($royalty_plan as $rp) {
			$users = User::where('status', 1)->where('team_business', '>=', $rp->business)->get();
			foreach ($users as $u) {
				$already_achieved = RoyaltyAchievedHistory::where('user_id', $u->id)->where('royalty_id', $rp->id)->exists();	  
        if (!$already_achieved) {
					$leg_1_business = $rp->business * $rp->leg_1 / 100;
					$leg_2_business = $rp->business * $rp->leg_2 / 100;
					$leg_other_business = $rp->business * $rp->leg_other / 100;
					$leg_1 = User::where('referral_id', $u->id)->where('self_team_total_business', '>=', $leg_1_business)->orderBy('self_team_total_business','desc')->first();
          if ($leg_1) {

            	$leg_2 = User::where('id','<>',$leg_1->id)->where('referral_id', $u->id)->where('self_team_total_business', '>=', $leg_2_business)->orderBy('self_team_total_business','desc')->first();
              if($leg_2){
							$leg_other_total = User::where('id', '<>', $leg_1->id)->where('id','<>',$leg_2->id)->where('referral_id', $u->id)->sum('self_team_total_business');
              if ($leg_other_total >= $leg_other_business) {
								  $pay_amount = $rp->one_time_royalty;

								// if (($u->total_earning + $pay_amount) > $u->capping_3x) {
								// 	$pay_amount = $u->capping_3x - $u->total_earning;
								// 	$trans_id = 'LI' . rand();
								// 	Transaction::create([
								// 		'user_id' => $u->id,
								// 		'trans_id' => $trans_id,
								// 		'description' => 'Capping 3x Completed',
								// 		'amount' => $pay_amount,
								// 		'type' => 'RY',
								// 	]);
								// }0

								if ($pay_amount > 0) {
									$save =	RoyaltyAchievedHistory::create([
										'user_id' => $u->id,
										'royalty_id' => $rp->id,  
										'royalty_bonus' => $pay_amount,
                    'power_leg_business'=>$leg_1_business,
                    'leg_2_business'=>$leg_2_business,
                    'other_leg_business'=>$leg_other_business
									]);


   $trans_id = 'LDR' . rand();
            $save = Income::create([
              'user_id' => $u->id,
              'amount' => $pay_amount ,
              'description' => "Leadership bonus recieved",
              'type' => 'rank_reward',
              'level'=>$rp->id,
              'purchase_id'=>$save->id
            ]);
                 
                        $user_wallet=UserWallet::where('user_id',$u->id)->first();
                        $new_balance = $user_wallet->reward_wallet = $user_wallet->reward_wallet + $pay_amount;
                        $user_wallet->withdrawl_wallet = $user_wallet->withdrawl_wallet + $pay_amount;
                        $user_wallet->total_earning = $user_wallet->total_earning + $pay_amount;
                        $user_wallet->save();

                         $u->rank_id=$rp->id;
                         $u->save();

									 
									Transaction::create([
										'user_id' => $u->id,
										'trans_id' => $trans_id,
										'description' => 'Leadership bonus recieved ' . '-' . $trans_id,
										'amount' => $pay_amount,
										'new_balance' => $new_balance,
										'type' => 'rank_reward',
										'income_id' => $save->id,
									]);
								}
							}
            }
					}
				}  //already achieved data exists condition end 

			}
		}



    return true;
	}




}
