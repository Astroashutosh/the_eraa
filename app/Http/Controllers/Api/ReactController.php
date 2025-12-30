<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LendingLog;
use App\Models\Package;
use App\Models\Transaction;
use App\Models\User;
use App\Models\UserWallet;
use Carbon\Carbon;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use App\Models\Income;
use App\Models\KycRequest;

class ReactController extends Controller
{
     public function all_packages(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => ['required','max:15','exists:users,id'],
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status' => '422',
                'msg' => $validator->errors()->first(),
            ], 422);
        }
        $status = 201;
        $msg = 'Failed';
        $max_package_id = 0;
        if ($max_package = LendingLog::where('user_id', $request->user_id)->orderBy('package_id', 'desc')->first()) {
            $max_package_id = $max_package->package_id;
        }
      //  $packages = Package::where('status', 1)->where('id', '>=', $max_package_id)->get();
        $packages=[];
        $all_packages= Package::where('status', 1)->get();
        foreach($all_packages as $ap){
           if($ap->id>=$max_package_id){
            $ap->status=1;
            $packages[]=$ap;
           }else{
            $ap->status=0;
            $packages[]=$ap;
           }
        }
        $status = 201;
        $msg = 'Data Fetched Successfully';
        return response()->json([
            'status' => $status,
            'msg' => $msg,
            'data' => $packages
        ]);
    }

      public function buy_package(Request $request)
    {
        
        
        $validator = Validator::make($request->all(), [
            'payment_method' => 'required|in:earning_wallet,web3_wallet',
            'package_id' => 'required',
            'user_id' => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status' => '422',
                'msg' => $validator->errors()->first(),
            ], 422);
        }
        
        
        if($request->payment_method=='web3_wallet'){
              $validator_web3 = Validator::make($request->all(), [
            'transaction_hash' => 'required',
            'wallet_address'=>'required',
        ]);
        
          if ($validator_web3->fails()) {
            return response()->json([
                'status' => '422',
                'msg' => $validator->errors()->first(),
            ], 422);
        }
            
        }
        
        
        
        $status = 201;
        $msg = 'Package Purchase Failed';
        $payment_method = $request->payment_method;
        $package_id = $request->package_id;
        $pack = Package::where(['id' => $package_id, 'status' => 1])->first();
        $user = User::where('id', $request->user_id)->first();

        if ($user) {
            $user_wallet = UserWallet::where('user_id', $request->user_id)->first();
            $logs = LendingLog::where('user_id', $request->user_id)->exists();
            if (empty($pack)) {
                $msg = "Package is not valid";
            } elseif ($payment_method == 'earning_wallet' &&  $user_wallet->withdrawl_wallet < $pack->price) {
                $msg = 'Earning Balance is low';
            } else {
                $status = 1;
                $lend['user_id'] = $user->id;
                $lend['lend_amount'] = $pack->price;
                $lend['package_id'] = $pack->id;
                $lend['package_name'] = $pack->title;
                $lend['payment_method'] = $payment_method;
                $lend['binary_capping'] = $pack->capping;
                $lend['roi'] = $pack->price * $pack->per_day_roi / 100;
                $lend['referral_bonus'] = $pack->price * $pack->referral_bonus / 100;
                $lend['status'] = 1;
                $lend['trx_hash']=$request->transaction_hash; 
                $lend['wallet_address']=$request->wallet_address; 
                $lend['created_at'] = Carbon::now();
                $lend['updated_at'] = Carbon::now();
                
                $store = LendingLog::create($lend);
                /******************************close store order**********************************/
                if ($store) {
                    $user_wallet->capping_5x += 5 * $pack->price;
                    if ($payment_method == 'earning_wallet') {
                        $user_wallet->withdrawl_wallet = $user_wallet->withdrawl_wallet - $pack->price;
                      
                    }
                     $user_wallet->save();
                    $referral_bonus = $pack->price * $pack->referral_bonus / 100;
                    distributeReferralCommission($user->referral_id, $user->id, $store->id, $referral_bonus);
                    //binary_business_update
                    updateDepositBV($user->id, $pack->price);
                    //binary_business_update
                    if ($pack->id > $user->package_id) {
                        User::where('id', $user->id)->update(array('package_id' => $pack->id, 'capping' => $pack->capping));
                    }
                    $new_balance = 0;

                    if (!empty($user->referral_id)) {
                        update_team_business($user->referral_id, $pack->price);
                    }
                    $user->self_business = $user->self_business + $pack->price;
                    $user->self_team_total_business = $user->self_team_total_business + $pack->price;
                    
                    if($user->status==0){
                    $user->status = 1;
                    $user->wallet_address=$request->wallet_address; 
                    $user->save();
                    }
                    //  distribute_user_level_income($user->referral_id, $user->id, $pack->price, $store->id, 0, $payment_method);
                    //  $round = Round::where('status', 1)->first();
                    //$trans = substr(strtoupper($round->name), 0, 3) . rand(11111, 99999);
                    $trans = 'INV' . rand(11111, 99999);
                    Transaction::create([
                        'user_id' => $user->id,
                        'trans_id' => $trans,
                        'description' => 'Package purchased Successfully',
                        'amount' => $pack->price,
                        'new_balance' => $user_wallet->withdrawl_wallet,
                        'income_id' => $store->id,
                        'type' => 'invest',
                    ]);
                    $status = 200;
                    $msg = "Package Purchased successfully";
                } else {
                    $msg = "Some problem occured please try later";
                }
            }
        } else {
            $status = 201;
            $msg = 'Invalid User';
        }
        return response()->json([
            'status' => $status,
            'msg' => $msg,
        ]);
    }
    
      public function user_wallet_balance(Request $request)
    {
        $status = 201;
        $msg = 'Something went wrong';
        $validator = Validator::make($request->all(), [
            'user_id' => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status' => '422',
                'msg' => $validator->errors()->first(),
            ], 422);
        }
        $user_wallet = UserWallet::where('user_id', $request->user_id)->first();
        if ($user_wallet) {
            $status = 200;
            $msg = 'Data fetched Successfully';
            return response()->json([
                'status' => $status,
                'msg' => $msg,
                'data' => $user_wallet
            ]);
        }
        return response()->json([
            'status' => $status,
            'msg' => $msg,
        ]);
    }
    
    
        public function reports(Request $request)
    {
        $status = 201;
        $msg = 'Something went wrong';
        $validator = Validator::make($request->all(), [
            'user_id' => 'required',
            'type' => 'required|in:referral,binary,milestone'
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status' => '422',
                'msg' => $validator->errors()->first(),
            ], 422);
        }

        if ($request->type == 'referral') {
            $list = Income::select('incomes.amount', 'incomes.created_at', 'users.first_name as name', 'users.username as username', 'transactions.trans_id')
                ->leftjoin('transactions', 'transactions.income_id', '=', 'incomes.id')
                ->leftjoin('users', 'incomes.from_id', '=', 'users.id')
                ->whereIn('incomes.type', ['R'])
                ->where(['incomes.user_id' => $request->user_id])->get();
        } elseif ($request->type == 'binary') {

            $list = Income::select('incomes.*', 'transactions.trans_id')
                ->leftjoin('transactions', 'transactions.income_id', '=', 'incomes.id')
                ->leftjoin('users', 'incomes.from_id', '=', 'users.id')
                ->whereIn('incomes.type', ['B'])
                ->where(['incomes.user_id' => $request->user_id])->get();
        } else {

            $list = Income::select('incomes.amount', 'incomes.created_at', 'users.first_name as name', 'users.username as username', 'transactions.trans_id')
                ->leftjoin('transactions', 'transactions.income_id', '=', 'incomes.id')
                ->leftjoin('users', 'incomes.from_id', '=', 'users.id')
                ->whereIn('incomes.type', ['milestone','daily_passive'])
                ->where(['incomes.user_id' => $request->user_id])->get();
        }

        if ($list->count() > 0) {
            $msg = 'Data fetched successfully';
            return response()->json([
                'status' => $status,
                'msg' => $msg,
                'data' => $list
            ]);
        } else {
            $msg = 'Data not found';
            return response()->json([
                'status' => $status,
                'msg' => $msg,
            ]);
        }
    }
    
    
      public function binary_tree(Request $request)
    {
        $status = 201;
        $msg = 'Something went wrong';
        $validator = Validator::make($request->all(), [
            'user_id' => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status' => '422',
                'msg' => $validator->errors()->first(),
            ], 422);
        }
        $my_tree = array();

        $root = User::where('username',$request->user_id)->first();
        if($root){
        array_push($my_tree, $root);
        $level_1_users = User::where('parent_id', $root->id)->orderBy('position')->get();
        for ($i = 0; $i <= 1; $i++) {
            if (isset($level_1_users[$i])) {
                $my_tree[1][$i] = $level_1_users[$i];
            } else {
                $my_tree[1][$i] = array();
            }
        }


        for ($i = 0; $i <= 1; $i++) {
            if (isset($level_1_users[$i])) {
                if ($i == 0) {
                    $level_2_left_users = User::where('parent_id', $level_1_users[$i]->id)->orderBy('position')->get();

                    for ($j = 0; $j <= 1; $j++) {

                        if (isset($level_2_left_users[$j])) {
                            $my_tree['left'][$j] = $level_2_left_users[$j];
                        } else {
                            $my_tree['left'][$j] = array();
                        }
                    }
                } else {

                    $level_2_right_users = User::where('parent_id', $level_1_users[$i]->id)->orderBy('position')->get();
                    for ($j = 0; $j <= 1; $j++) {

                        if (isset($level_2_right_users[$j])) {
                            $my_tree['right'][$j] = $level_2_right_users[$j];
                        } else {
                            $my_tree['right'][$j] = array();
                        }
                    }
                }
            } else {

                if ($i == 0) {
                    $my_tree['left'][0] = NULL;
                    $my_tree['left'][1] = NULL;
                } else {

                    $my_tree['right'][0] = NULL;
                    $my_tree['right'][1] = NULL;
                }
            }
        }
        // foreach($level_1_users as $l1){
        //     if($l1->position=='L'){
        //     $level_2_left_users=User::where('parent_id',$l1->id)->orderBy('position')->get();
        //     $my_tree['left']=$level_2_left_users;
        //     }else{
        //     $level_2_right_users=User::where('parent_id',$l1->id)->orderBy('position')->get();
        //      $my_tree['right']=$level_2_right_users;
        //     }
        // }
        $status = 200;
     //   dd($my_tree);
        $msg = 'Data Fetched Successfully';
        return response()->json([
            'status' => $status,
            'msg' => $msg,
            'data' => $my_tree
        ]);

       }else{
        $msg='Invalid userid';
         return response()->json([
            'status' => $status,
            'msg' => $msg,
            'data' => $my_tree
        ]);
       }
    }
    
    
    
    
    
     public function send_otp_for_registration(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'  => 'required',
            'email' => 'required|email',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => '422',
                'msg'    => $validator->errors()->first(),
            ], 422);
        }


        $otp = rand(100000, 999999);

        // send email
        // Mail::to($user->email)->send(new SendOtpMail($otp));

        $message = '<p style="font-family: sans-serif; font-size: 14px; margin: 0; margin-bottom: 15px;">
    Thank you for registering with us!
</p>';

        $message .= '<div style="width: 100%; text-align: center; margin: 20px 0;">
    <b style="font-family: sans-serif; font-size: 14px; font-weight: bold; ">Your One-Time Password (OTP) is</b>
</div>';

        $message .= '<div style="width: 100%; text-align: center; margin-bottom: 15px;">
  <b style="font-family: sans-serif; font-size: 20px; font-weight: normal; margin: 0; margin-bottom: 15px; color:#fff;">' . $otp . '</b>
</div>';

        $message .= '<p style="font-family: sans-serif; font-size: 14px; margin: 0; margin-bottom: 15px;">
    Please enter this code to verify your email. The OTP is valid for the next 10 minutes.
</p>';

        $message .= '<p style="font-family: sans-serif; font-size: 14px; color: red; margin: 0;">
    For your security, never share your OTP with anyone.
</p>';

        // send email
        send_email($request->email, 'Your OTP for Registration in EmirROI', $request->name, $message);
        return response()->json([
            'status' => '200',
            'msg'    => 'OTP sent successfully to your email',
            'otp' => $otp
        ]);
    }


    
    
    
   public function upload_kyc_details(Request $request){
  
           $validator = Validator::make($request->all(), [
              'user_id'=>'required|exists:users,id',
            'dob'  => 'required',
            'id_number' => 'required',
            'id_document' => 'required|file|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => '422',
                'msg'    => $validator->errors()->first(),
            ], 422);
        }
         $status=201;
         $msg='Something went wrong';
         $kyc=new KycRequest;
         $kyc->user_id=$request->user_id;
         $kyc->dob=$request->dob;
         $kyc->adhaar_number=$request->id_number;
        if ($request->file('id_document')) {
            $image = time() . '.' . $request->id_document->extension();
            $request->id_document->move(public_path('uploads/doc'), $image);
            $kyc->adhaar_front = $image;
            }
        $kyc->save();
       if($kyc->save()){
       $status=200;
       $msg='Updated Successfully';
        }
        return response()->json([
            'status' => $status,
            'msg'    => $msg,    
        ]);
    }

    
    

}
