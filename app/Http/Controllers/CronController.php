<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Transaction;
use App\Models\Income;
use App\Models\WithdrawMethod;
use App\Models\WithdrawTransaction;
use Illuminate\Support\Facades\Session;
use App\Models\Package;
use App\Models\Deposit;
use App\Models\Gateway;
use App\Models\Membership;
use App\Models\LogActivity;
use App\Models\ExchangeRecord;
use App\Models\LendingLog;
use App\Models\RoiTransaction;
use App\Models\General;
use App\Models\TokenTransaction;
use App\Models\RestakingPurchase;
use App\Models\RestakingTransactions;
use App\Models\Rank;
use App\Models\CronJob;
use App\Models\MemberExtra;
use App\Models\UserWallet;
use App\Models\PoolTeam;
use App\Models\BonusRank;
use App\Models\Order;

use App\Models\UserPersonalDetail;
use App\Models\RegisterPayment;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;
use DB;
class CronController extends Controller
{
    //
	public function testJob(Request $req){
       


       // $dd=generateBinaryPayout();

    
        //$dd=CronJob::update_user_global_ranks();
       // $dd=CronJob::leadership_bonus_jobs();


        

	} 

  public function createNewAccount(Request $req){

      for($i=2;$i<200;$i++)
      {
       $sms_code = substr(time(), 4);
       $email_code = substr(rand(),0,6);
       $pass='123456';
       $first_name="demo ".$i;
       $email='demo'.$i.'@gmail.com';
        $phone_no=rand(1111111111,999999999);
        $ref_id=2;
        $sponsor_id=$ref_id;
        $poss = 'L';
        $parent_id =  getLastChildOfLR($sponsor_id,$poss);
        $child_id=getLastPairId();
        $user= User::create([
        'username' => generate_username(),
        'first_name' => $first_name,
        'referral_id' => $ref_id,
        'parent_id' => $parent_id,
        'child_id' => $child_id,
        'position' => $poss,
        'email' => $email,
        'phone_no' => $phone_no,
        'country' => '91',
        'password' => Hash::make($pass),
        'email_verified'=>1,
        'status'=>1,
        'is_password_updated'=>1,
        'smsv'=>1,
        'email_code'=>$email_code,
        'sms_code'=>$sms_code,
        'email_verification_token' => Str::random(32),
         'ip' => myip(),
        ]);
        UserWallet::create(['user_id' => $user['id'] ]);
        UserPersonalDetail::create(['user_id' => $user['id'],'country' => $user['country']]);
        MemberExtra::create(['user_id' => $user['id'],'parent_id'  => $user['parent_id']]);
        update_team_size($user['referral_id']);
        addFreeSubscription($user['id']);
        create_pool_team_head($user['id'],$pool=1,$package_id=1);
        create_pool_team_head($user['id'],$pool=1,$package_id=2);
        create_pool_team_head($user['id'],$pool=1,$package_id=3);

       }

  } 

public function company_turnover(){
    $total_turn=CompanyTurnover::where('id',1)->first();
    $total_user=User::where('status',1)->count();
    $distribute_peruser=$total_turn->amount/$total_user;
    $users=User::where('status',1)->get();
    foreach($users as $usr)
     {
      $wallet=UserWallet::where('user_id',$usr->id)->first();
      $newbal=$wallet->balance=$wallet->balance+$distribute_peruser;
      $wallet->turnover_wallet=$wallet->turnover_wallet+$distribute_peruser;
      $wallet->save();
      
      $trans_id='CT'.rand();

      Transaction::create([        
       'user_id' => $usr->id,
       'trans_id' => $trans_id,                        
       'description' => 'Company Turnover Bonus Of '.$distribute_peruser,
       'amount' => $distribute_peruser,
       'new_balance' => $newbal,
       'type' => 'company_turnover'                        
      ]);
      if($wallet){
        $msg = "Company profit generated successfully.";
      }else{
          $msg = "Server busy please try later";
       } 
    }
    CompanyTurnover::where('id',1)->update(['amount'=>0]);
  }



  function rank_archived()
  {  
        $rank = Rank::get();
        $child_counter    = MemberExtra::where('user_id', '!=' ,1)->get();

        if(!empty($rank) && !empty($child_counter)) 
        {   
            foreach($child_counter as $child)
            {
                $uid = $child->user_id ;
                $left_member =  $child->left_paid;
                $right_member = $child->right_paid;
                $min_pv = $right_member < $left_member ? $right_member:$left_member;

                $total_pairs = $min_pv;
                //dd($total_pairs);



                foreach($rank as $comm)
                {
                    $check_purchese_id = Income::where('purchase_id', $comm->id)
                                        ->where('user_id', $uid)->count();
                   
                    if($check_purchese_id == 0)
                    {
                        
                        if(($total_pairs >= $comm->direct))
                        {
                             //dd($total_pairs);
                            
                              // echo $total_pairs;
                              // echo "<br>";
                              $user_check_status = User::find($uid);
                              if($user_check_status->status == 1)
                              {
                                  // echo $user_check_status;
                                  // echo "<br>";
                                  $user = User::find($uid);
                                  if($user->rank < $comm->id){
                                    $user->rank = $comm->id; 
                                  }
                                  $user->save();
                                  // binary income.
                                  $income =  new Income();
                                  $income->user_id = $uid;
                                  $income->amount = $comm->reward_token;
                                  $income->type = 'rank';
                                  $income->description = 'Rank Archived : '.$comm->rank_name;
                                  $income->purchase_id = $comm->id;
                                  $income->rank = $comm->rank_name;
                                  $income->save();
                                 
                              } 
                                           
                        }
                    }    
                }
            }
        }
        
  }  
    
  /// start bonus rank.

  function bonus_rank_archived()
  {  
        $bonus_rank = BonusRank::get();
        $users    = User::where('id', '!=' ,1)->where('status', 1)->get();

        if(!empty($bonus_rank) && !empty($users)) 
        {   
            foreach($users as $user)
            {
                $uid = $user->id ;
                $self_business =  $user->self_business;
                $team_business =  $user->team_business;
                $total_pv      =  $user->self_business+$team_business;

                // echo 'user id '.$uid.' self business '.$self_business.' total team '.$team_business.'  total pv '.$total_pv;
                // echo "<br>";

                foreach($bonus_rank as $brank)
                {
                    $check_purchese_id = Income::where('type', 'bonus_rank')
                                        ->where('purchase_id', $brank->id)
                                        ->where('user_id', $uid)->count();

                    $slab =$brank->slab;                    
                    $percentage =$brank->percentage;
                    $bonus_rank_name = $brank->bonus_rank;                    
                   
                    if($check_purchese_id == 0)
                    {
                        
                        if(($total_pv >= $brank->slab))
                        {
                                // echo 'user id '.$uid.' self business '.$self_business.' total team '.$team_business.'  total pv '.$total_pv;
                                // echo "<br>";
                              
                              $user = User::find($uid);
                              // if($user->rank < $comm->id){
                              //   $user->rank = $comm->id; 
                              // }
                              $user->bonus_rank = $brank->id;
                              $user->slab = $slab;
                              $user->bonus_rank_comm = $percentage;
                              $user->save();

                              // //bonus rank income.

                              $income =  new Income();
                              $income->user_id = $uid;
                              $income->amount = $slab;
                              $income->bonus_rank_comm = $percentage;
                              $income->type = 'bonus_rank';
                              $income->description = 'Bonus Rank : '.$bonus_rank_name;
                              $income->purchase_id = $brank->id;
                              $income->rank = $bonus_rank_name;
                              $income->save();
                                 
                                           
                        }
                    }    
                }
            }
        }
        
  } 

  /// end bonus rank.

  
  
  

    function testgapcomm()
    {
        $user = User::where('id', 7)->first();
        $parent_id = $user->parent_id;
        $user_id = $user->id;
        $amount = $user->slab;
        $purchase_id = 1;
        $i = 0;
        $getPercentage = 0;
       

        gap_comm($parent_id,$user_id,$amount,$purchase_id,$i,$getPercentage);

    }




}
