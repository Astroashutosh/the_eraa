<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Transaction;
use App\Models\Income;
use App\Models\WithdrawMethod;
use App\Models\WithdrawTransaction;
use Auth;
use Illuminate\Support\Facades\Session;

use App\Models\Package;
use App\Models\Deposit;
use App\Models\Gateway;
use App\Models\Membership;
use App\Models\LogActivity;
use App\Models\ExchangeRecord;
use App\Models\LendingLog;
use Carbon\Carbon;
use App\Models\RoiTransaction;
use App\Models\TokenTransaction;
use App\Models\TransferRecord;
use App\Models\LotteryWinner;

use App\Models\Transpin;
use App\Models\TransferPin;
use App\Models\Reqpin;
use App\Models\TokenSetting;
use App\Models\UserWallet;


class UserPinController extends Controller
{
    //

    
    public function transactionPin()
    {
        $data['page_title']='Transfer Pin';
        
       
        $data['pins']=Transpin::join('packages','packages.id','=','transpins.package_id')
        ->join('transfer_pins','transfer_pins.pin_id','=','transpins.id')
        ->select('transpins.*','packages.title','packages.price','packages.pv','transfer_pins.allot_by')
        ->where('transpins.allot_uid',Auth::user()->id)
        ->where('transpins.type','package')
         ->orderBy('transpins.id','desc')
        ->get();
        $data['packages'] =Package::where('status',1)->get();
        $data['logs']=LendingLog::where('user_id',Auth::user()->id)->exists();
       // $data['users'] =User::whereNotIn('id',[1])->get();
        return view('manage.user.pin_management.transaction_pin', $data);
    }

   public function verifyUserPinTransfer(Request $request){
    $success = false;
    $message = "";
    $url="";
    $mlmid = Auth::user()->id;
    $pin_id = isset($request->ids)?$request->ids:'';
    $uid = $request->user_id;
    if(!empty($uid))
    {
        if(!empty($pin_id))
        {
            $success = true; 
        }
        else
        {
            $message = "Select atleast one  pin.";
        }
    }
    else
    {
        $message = "Select user to transfer.";
    }

    echo json_encode(array(
        "success"=>$success,
        "message" => $message
    ));

   }
  public function userPinTransfer(Request $request){


    $success = false;
    $message = "";
    $url="";
    $mlmid = Auth::user()->id;
    $pin_id = isset($request->ids)?$request->ids:'';
    $username = $request->user_id;
    if(!empty($username))
    {
        if(!empty($pin_id))
        {
            $user=User::where('username',$username)->first();

            $uid=$user->id;

          if(Auth::id() !=$uid)  
          {

           // print_r($pin_id);
           // die;
            $x = transferpin_to_user($mlmid,$uid,$pin_id);
            if($x == 1)
            {
                $success = true;
                $message = "Pin has been transferred";
            }
            else
            {
                $message = "Some of the pin cannot be transfer";
            }
          }else{
            $message = "You can not transfer to self";
          }  
        }
        else
        {
            $message = "Select atleast one pin";
        }
    }
    else
    {
        $message = "Enter userid to transfer.";
    }

    echo json_encode(array(
        "success"=>$success,
        "message" => $message
    ));
   }


    public function transferredPin()
    {
        $data['page_title']='Transferred Pins';
        $data['pins']=Transpin::where('transfer_pins.allot_by',Auth::user()->id)->join('packages','packages.id','=','transpins.package_id')
        ->join('transfer_pins','transfer_pins.pin_id','=','transpins.id')
        ->select('transfer_pins.*','transpins.pin_code','packages.title','packages.price','packages.pv','transpins.status')
        ->where('transpins.type','package')
        ->orderBy('transfer_pins.id','desc')
        ->get();

        // print_r($data['pins']);die;

        return view('manage.user.pin_management.transferred_pin', $data);
    }

    public function requestPin()
    {
        $data['page_title']='Request Pins';

     $data['pins']=Reqpin::where('reqpins.uid',Auth::user()->id)
     ->join('packages','packages.id','=','reqpins.package_id')
        ->select('reqpins.*','packages.title')
        ->where('reqpins.type','package')
        ->orderBy('reqpins.id','desc')
        ->get();
          $data['packages'] =Package::where('status',1)->get();
        
        $data['userWallet'] =UserWallet::where('user_id',Auth::user()->id)->first();
        return view('manage.user.pin_management.request_pin', $data);
    }


   public function userPinRequestSubmitTessts(Request $request){
    $success = false;
    $message = "";
    $url="";    
    $tpass="";

    $mlmid = Auth::user()->id;
    $no_of_pin = isset($request->no_of_pin)?$request->no_of_pin:'';
    $package_id = isset($request->package_id)?$request->package_id:'';
    $payment_wallet=$request->payment_wallet;
    $password=$request->trans_password;

    if(!empty(Auth::user()->tpassword)){

    

    if (!empty($password) && (Hash::check($password, Auth::user()->tpassword))) {

       
    if(!empty($package_id))
    {
        $user=User::find(Auth::id());   
        $pack=Package::where('id',$package_id)->first();
        


        if(!empty($no_of_pin) && $no_of_pin>0)
        {
          $pin_amount=$no_of_pin*$pack->price;
        
          if($payment_wallet=='main_wallet')
          {
            $user_balance=$user->balance;
          }elseif ($payment_wallet=='weekly_payout') {
             $user_balance=$user->weekly_payout;
          }elseif ($payment_wallet=='mid_month_payout') {
             $user_balance=$user->mid_month_payout;
          }elseif ($payment_wallet=='monthly_payout') {
             $user_balance=$user->monthly_payout;
          }  
        
          if($user_balance >= $pin_amount && !empty($payment_wallet))
          {
            

            if($payment_wallet=='main_wallet')
              {
                $new_balance=$user->balance=$user->balance-$pin_amount;
              }elseif ($payment_wallet=='weekly_payout') {
                 $new_balance=$user->weekly_payout=$user->weekly_payout-$pin_amount;
              }elseif ($payment_wallet=='mid_month_payout') {
                 $new_balance=$user->mid_month_payout=$user->mid_month_payout-$pin_amount;
              }elseif ($payment_wallet=='monthly_payout') {
                $new_balance=$user->monthly_payout=$user->monthly_payout-$pin_amount;
              }  

            $user->save();

          
       
      
        $message1 ="You have successfully generated $no_of_pin coupon with package <b>$pack->title</b> worth Rs. $pack->price ";
      send_email($user['email'], 'Transaction Pin Generated' ,$user['first_name'].' '.$user['last_name'], $message1);

            $data['uid']=$mlmid;
            $data['no_of_pin']=$no_of_pin;
            $data['package_id']=$package_id;
            $data['payment_wallet']=$payment_wallet;
            $data['status']=0;
            $qry = Reqpin::create($data);
            $login_uid=1;
            $x=transferpin($login_uid,$user->id,$package_id,$no_of_pin);
            if($x==1)
            {
                 $pin=Reqpin::where('id',$qry->id)->first();
                 $date = date('Y-m-d G:i:s');
                 $pin['status']=1;
                 $pin['approve_date']=$date;
                 $pin->save();

                   $trans_id='TP'.rand();
                          Transaction::create([
                        'user_id' => Auth::id(),
                        'trans_id' => $trans_id,
                        'description' => 'You have generated pin with  '. '#ID'.'-'.$trans_id,
                        'amount' => $pin_amount,
                        'new_balance' => $new_balance,
                        'type' => 'TranferPin',
                        'charge' => 0,
                        'income_id' => $qry->id,
                    ]);
                         
                $success = true;
                $message = "Pin generated successfully.";
            }
            else
            {
                $message = "Some problem occur while sending request.";
            }

        }else{
            $message = "You do not have enough balance in your wallet.";    
        }

        }
        else
        {
            $message = "Enter Valid Quantity of Transaction pin.";
        }
    }
    else
    {
        $message = "Select Package to request pin.";
    }
    }else{

         $message = "Please enter correct password.";

    }
}else{
      $url=url('change-password');
       $tpass='yes';
         $message = "Please update your transaction password first.";

    }
    echo json_encode(array(
        "success"=>$success,
        "url" => $url,
        "tpass" => $tpass,
        "message" => $message,
    ));

  }




  public function userPinRequestSubmit(Request $request){
    $success = false;
    $message = "";
    $url="";
    $mlmid = Auth::user()->id;
    $no_of_pin = isset($request->no_of_pin)?$request->no_of_pin:'';
    $package_id = isset($request->package_id)?$request->package_id:'';
    $user_wallet=UserWallet::where('user_id',Auth::user()->id)->first();
    $pack=Package::find($package_id);
    $required_balance=$no_of_pin*$pack->pv;

    if(empty($package_id))
    {
        $message = "Select package to generate pin.";
    }
    elseif(empty($no_of_pin))
    {
        $message = "Enter number of pin.";
    }
    elseif($required_balance > $user_wallet->balance){
       $message = "Your wallet bonus is low.";
    }
    else{
           

            $new_balance=$user_wallet->balance=$user_wallet->balance -$required_balance; 
            $user_wallet->save();
            $login_uid=1;
            $x=transferpin($login_uid,$mlmid,$package_id,$no_of_pin);
            if($x==1)
            {
                $date = date('Y-m-d G:i:s');
                $data['uid']=$mlmid;
                $data['no_of_pin']=$no_of_pin;
                $data['package_id']=$package_id;
                $data['amount']=$pack->price;
                $data['pv']=$pack->pv;
                $data['total_pv']=$pack->pv*$no_of_pin;
                $data['total_amount']=$required_balance;
                $data['approve_date']=$date;
                $data['payment_wallet']='earning_wallet';
                $data['type']='package';
                $data['status']=1;
                 $qry = Reqpin::create($data);
                $trans_id='PG'.rand();
                Transaction::create([
                'user_id' => $mlmid,
                'trans_id' => $trans_id,
                'description' => 'Transaction  pin generated ',
                'amount' => $required_balance,
                'new_balance' => $new_balance,
                'type' => 'PinGenerated',
                'charge' => 0,
                'income_id' => $qry->id,
            ]);
                $success = true;
                $message = "Pin generated successfully.";
            }
            else
            {
                $message = "Some problem occur while sending request.";
            }
            
           
    }
           
     
    

    echo json_encode(array(
        "success"=>$success,
        "message" => $message
    ));

  }

 public function userPinRequestDelete(Request $request){
    $success = false;
    $message = "";
    $req_id = $request->id;
    $delrecord = Reqpin::where('id',$req_id)->delete();
       if($delrecord)
    {
        $success = true;
        $message = "Request Deleted Successfully";
    }
    else
    {
        $message = "Some Problem Occur, While Deleting.";

    }
    echo json_encode(array(
        "success"=>$success,
        "message" => $message
    ));
 }

    public function myUsedPin()
    {
        $data['page_title']='My Used Pin';
        $data['pins']=Transpin::where(['transpins.uid'=>Auth::user()->id,'transpins.status'=>1])
        ->join('packages','packages.id','=','transpins.package_id')
        ->select('transpins.*','packages.title','packages.pv','packages.price')
        ->where('transpins.type','package')
        ->orderBy('transpins.id','desc')
        ->get();

        return view('manage.user.pin_management.myused_pin', $data);
    }

    public function myUnusedPin()
    {
        $data['page_title']='My Unused Pin';
         $data['pins']=Transpin::where(['transpins.allot_uid'=>Auth::user()->id,'transpins.status'=>0])
        ->join('packages','packages.id','=','transpins.package_id')
        ->select('transpins.*','packages.title','packages.pv','packages.price')
        ->where('transpins.type','package')
        ->orderBy('transpins.id','desc')
        ->get();
        return view('manage.user.pin_management.myunusedpin', $data);
    }

    public function check_unused_pin(Request $request)
    {
        $pin_code=$request->pin_code;
        $pins=Transpin::where(['allot_uid'=>Auth::user()->id,'transpins.pin_code'=>$pin_code,'transpins.status'=>0])->first();
        if(!empty($pins)){
            return "<b class='text-success' style='margin-bottom:20px;margin-top:10px'>Pin is available.</b>";
        }else{
            return "<b class='text-danger' style='margin-bottom:20px;margin-top:10px'>Please enter a valid user coupon.</b>";
        }
    }

 public function confirmUserAjax(Request $request)
          {
            if (Auth::user()->username == $request->name)
            {
              return "<b class='text-warning' style='margin-bottom:20px;margin-top:10px'>Please try with different username</b>";
            }else{
              $user=User::where(['username'=>$request->name])->first();
              if(!empty($user))
              {
                $uid=$user->id;
                echo "<b class='text-success'style='margin-bottom:20px;'>".$user->first_name." ".$user->last_name."</b>
                <input type='hidden' name='user_id' value='$uid' >";
              }else{
                return "<b class='text-danger' style='margin-bottom:20px;margin-top:10px'>Username does not found.</b>";
              }
            }
          }


      

    public function requestProductPin()
    {
        $data['page_title']='Generate Pins';

     $data['pins']=Reqpin::where('reqpins.uid',Auth::user()->id)
        ->select('reqpins.*')
        ->where('reqpins.type','product')
        ->orderBy('reqpins.id','desc')
        ->get();
       $data['userWallet'] =UserWallet::where('user_id',Auth::user()->id)->first(); 
        return view('manage.user.product_pin.request_pin', $data);
    }   



  public function productPinRequestSubmit(Request $request){
    $success = false;
    $message = "";
    $url="";
    $mlmid = Auth::user()->id;
    $no_of_pin = isset($request->no_of_pin)?$request->no_of_pin:'';
    $amount = $request->amount;
    $pv = $request->pv;

    $point=TokenSetting::find(1);
    $total_pv=$amount*$point->value*$no_of_pin;   
    $total_price=$amount*$no_of_pin;   

     $user_wallet=UserWallet::where('user_id',Auth::user()->id)->first();


   
    
    if(empty($amount) || $amount<=0)
    {
         $message = "Pin amount is required";
    }
    elseif (empty($pv) || $pv<=0) {
         $message = "PV is required";
    }
    elseif (empty($no_of_pin)) {
        $message = "Enter Number of Pin.";
    }
    elseif($total_pv > $user_wallet->balance){
       $message = "Your wallet bonus is low.";
    }
    else{
          

            $new_balance=$user_wallet->balance=$user_wallet->balance -$total_pv; 
            $user_wallet->save();
            $login_uid=1;
           
            $x=transferPackPin($login_uid,$mlmid,$amount,$pv,$no_of_pin);
            if($x==1)
            {
                $date = date('Y-m-d G:i:s');
                $data['uid']=$mlmid;
                $data['no_of_pin']=$no_of_pin;
                $data['package_id']=0;
                $data['amount']=$amount;
                $data['pv']=$pv;
                $data['total_amount']=$total_price;
                $data['total_pv']=$total_pv;
                $data['approve_date']=$date;
                $data['payment_wallet']='earning_wallet';
                $data['type']='product';
                $data['status']=1;
                $qry = Reqpin::create($data);
                $trans_id='PG'.rand();
                Transaction::create([
                'user_id' => $mlmid,
                'trans_id' => $trans_id,
                'description' => 'Transaction  pin generated ',
                'amount' => $total_pv,
                'new_balance' => $new_balance,
                'type' => 'PinGenerated',
                'charge' => 0,
                'income_id' => $qry->id,
            ]);
                $success = true;
                $message = "Pin generated successfully.";
            }
            else
            {
                $message = "Some problem occur while sending request.";
            }

            



       
    }
   

    echo json_encode(array(
        "success"=>$success,
        "message" => $message
    ));

  } 



  public function transactionProductPin()
    {
        $data['page_title']='Transfer Pin';
        
       
        $data['pins']=Transpin::join('transfer_pins','transfer_pins.pin_id','=','transpins.id')
        ->select('transpins.*','transfer_pins.allot_by')
        ->where('transpins.allot_uid',Auth::user()->id)
        ->where('transpins.type','product')
         ->orderBy('transpins.id','desc')
        ->get();
       
        return view('manage.user.product_pin.transaction_pin', $data);
    }



public function productPinTransfer(Request $request){


    $success = false;
    $message = "";
    $url="";
    $mlmid = Auth::user()->id;
    $pin_id = isset($request->ids)?$request->ids:'';
    $username = $request->user_id;
    if(!empty($username))
    {
        if(!empty($pin_id))
        {
            $user=User::where('username',$username)->first();
            $uid=$user->id;
          if(Auth::id() !=$uid)  
          {

           // print_r($pin_id);
           // die;
            $x = transferpin_to_user($mlmid,$uid,$pin_id);
            if($x == 1)
            {
                $success = true;
                $message = "Pin has been transferred";
            }
            else
            {
                $message = "Some of the pin cannot be transfer";
            }
          }else{
            $message = "You can not transfer to self";
          }  
        }
        else
        {
            $message = "Select atleast one pin";
        }
    }
    else
    {
        $message = "Enter userid to transfer.";
    }

    echo json_encode(array(
        "success"=>$success,
        "message" => $message
    ));
   }


 public function transferredProductPin()
    {
        $data['page_title']='Transferred Pins';
        $data['pins']=Transpin::where('transfer_pins.allot_by',Auth::user()->id)
        ->join('transfer_pins','transfer_pins.pin_id','=','transpins.id')
        ->select('transfer_pins.*','transpins.pin_code','transpins.amount','transpins.pv','transpins.status')
        ->where('transpins.type','product')
        ->orderBy('transfer_pins.id','desc')
        ->get();

        // print_r($data['pins']);die;

        return view('manage.user.product_pin.transferred_pin', $data);
    }




public function myUsedProductPin()
    {
        $data['page_title']='My Used Product Pin';
        $data['pins']=Transpin::where(['transpins.uid'=>Auth::user()->id,'transpins.status'=>1])
        
        ->select('transpins.*')
        ->where('transpins.type','product')
        ->orderBy('transpins.id','desc')
        ->get();

        return view('manage.user.product_pin.myused_pin', $data);
    }

    public function myUnusedProductPin()
    {
        $data['page_title']='My Unused Product Pin';
         $data['pins']=Transpin::where(['transpins.allot_uid'=>Auth::user()->id,'transpins.status'=>0])
        ->select('transpins.*')
        ->where('transpins.type','product')
        ->orderBy('transpins.id','desc')
        ->get();
        return view('manage.user.product_pin.myunusedpin', $data);
    }





}
