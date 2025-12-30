<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Kevupton\LaravelCoinpayments\Exceptions\IpnIncompleteException;
use Kevupton\LaravelCoinpayments\Models\Ipn;
use Kevupton\LaravelCoinpayments\Models\Transaction;

use App\Models\LendingLog;
use App\Models\Deposit;
use App\Models\User;
use App\Models\BusinessValue;
use App\Models\Transaction as TransactionHistory;
use DB;

class CoinpaymentsController extends Controller
{
    //
   




    // coinpayemnt IPN
public function handleIPN(Request $request)
    {
       
        $secretKey = config('coinpayments.ipn_secret'); // Get your IPN secret from config
        $rawPostData = $request->getContent();
        
        
         
        $hmacHeader = $request->header('HMAC');
        $calculatedHmac = hash_hmac('sha512', $rawPostData, $secretKey);
        if ($hmacHeader !== $calculatedHmac) {
          //   Log::warning('IPN HMAC mismatch: Possible tampering');
           //  return response('Unauthorized', 401);
          ///$msg="IPN HMAC mismatch: Possible tampering";
           //return redirect('minting-log')->with("msg",$msg);
           die();
        }
       // $ipnData = json_decode($rawPostData, true);
       
    
        // Process the IPN data
        // $paymentStatus = $ipnData['status'];
        // $paymentAmount = $ipnData['amount'];
        // $transactionId = $ipnData['txn_id'];
        // $transactionId = 'CPHI6ARSXUAH76G42JNRCAM5EX';
     
     
 
    
    /**********************Start for withdraw  ipn****************************/ 
    
   /*   
    if(!empty($request->id) && $request->ipn_type=='withdrawal') 
    { 
        
         
    $ref_id = $request->id;      
    
      $countWD=DB::table('cp_withdrawals')->where('ref_id',$ref_id)->count();
      
      if($countWD==1)
      {
          $status = intval($request->status);
          $paymentStatus = intval($request->status);
          $status_text = $request->status_text;
          $txn_id = $request->txn_id;
          $amount2 = $request->amount2;
          $amount = $request->amount;
          DB::table('cp_withdrawals')->where('ref_id',$ref_id)->update([
            'status'=>$paymentStatus,
            'txn_id'=>$txn_id,
            'amount2'=>$amount,
            'amounti'=>$amount2,
            'ipn_data'=>$rawPostData,
            'updated_at'=>date('Y-m-d H:i:s'),
        ]);
         
         $pstatus=1;
         if($paymentStatus== -1)
         {
            $pstatus=3; 
         }
         elseif($paymentStatus== 2){
             $pstatus=2; 
         }
         
         
         
         
         $wd= DB::table('withdraw_transactions')->where('withdraw_id',$ref_id)->update([
                'status' =>$pstatus,
                'transaction_hash' =>$txn_id,
                'response' =>$rawPostData,
               'updated_at'=>date('Y-m-d H:i:s'),
              ]);
        
        
        
        
      }
      
      
      
        
    }

    */
    
    /**********************Start for close  ipn****************************/ 
    
    
    /**********************Start for package purchase ipn****************************/ 
     
   // && $request->ipn_type=='api'
     
    if(!empty($request->txn_id) && $request->ipn_type=='api') 
    {
         $transactionId = $request->txn_id;     
    
    $countPurchase=DB::table('cp_transactions')->where('txn_id',$transactionId)->count();
    
    if($countPurchase==1)
    {
        
         $status = intval($request->status);
          $paymentStatus = intval($request->status);
          $status_text = $request->status_text;
          $received_amount = $request->amount1;
          $transactionId = $request->txn_id;
          $received_confirms = $request->received_confirms;
    
        DB::table('cp_transactions')->where('txn_id',$transactionId)->update([            
            'received_amount'=>$received_amount,
            'status'=>$paymentStatus,
            'status_text'=>$status_text,
            'received_confirms'=>$received_confirms,
            'ipn_data'=>$rawPostData,
            'updated_at'=>date('Y-m-d H:i:s'),
        ]);
        
      
     $lend=LendingLog::where('trx_hash',$transactionId)->first(); 
    if(!empty($lend))
    {
        $invest_amount=$lend->lend_amount;

        if(($paymentStatus>=100 || $paymentStatus==2) && $received_amount == $invest_amount ){
          $status=1;

          $lend->confirmations=$received_confirms;
        }
        else if($paymentStatus== -1){
          $status=3;
        }
        else{
          $status=0;
        } 
        
        $lend->response=$rawPostData;
        $lend->status=$status;
        $save=$lend->save();
       
        $user=User::where('id',$lend->user_id)->first();
        if($status==1 && $status_text=='Complete'){

            $userWallet=UserWallet::where('user_id',$lend->user_id)->first();        
            $new_balance= $userWallet->balance;
           // $store=$userWallet->save();

        if($user->status==0)
           {

             $user->status=1;
             deductFreeMemberBelow($user['id'], 'FREE');
             updateMemberBelow($user['id'], 'PAID');
             updatePair($user['id']);
             enableBinaryIncome($user->parent_id);
            }


          $user->self_business=$user->self_business+$lend->lend_amount;
          $user->save();
         

          $trans='ML'.rand();
           TransactionHistory::create([
            'user_id' => $user->id,
            'trans_id' => $transactionId,
            'description' => ' Invested in '.$pack->title.' with Id#'.$trans,
            'amount' => $invest_amount,
            'new_balance' => $new_balance,
            'income_id' =>$lend->id,  
            'type' =>'invest',  
          ]);
          

            $total_bv=new BusinessValue();
            $total_bv->user_id=$user->id;
            $total_bv->parent_id=$user->parent_id;
            $total_bv->amount=$invest_amount;
            $total_bv->save();

            updateDepositBV($user->id,$invest_amount);

           if(!empty($user->referral_id))
           {    
              update_team_business($user->referral_id,$invest_amount);              
            
         /*   $invest_count=LendingLog::where('user_id',$user->id)->count();
             if($invest_count==1)
             {  }

         */
              distributeReferralCommission($user->referral_id,$user->id,$invest_amount,$lend->id);
             
           }
          
      
    $message ='Congratulations, Your investment process complete. You invested '.general()->symbol.$invest_amount.' in <b>'.$pack->title.'</b>.';
     send_email($user['email'], 'Investment Completed ', $user['first_name'].''.$user['last_name'], $message);
       
        \Log::info('Coinpayment received and processed successfully');
        //return response('OK', 200);
           }else{
                \Log::info('Coinpayment failed');
           }
       
        }
       
    }
    
    }
    /**********************Close for package purchase ipn****************************/
       
       
        
    }
// coinpayemnt IPN   






    /**
     * The manual approach to IPNS.
     * Please look at events for a nicer, cleaner event driven approach.
     *
     * @param Request $request
     */
    public function validateIpn (Request $request)
    {
        try {
            /** @var Ipn $ipn */
            $ipn = \Coinpayments::validateIPNRequest($request);


            // if the ipn came from the API side of coinpayments merchant
            if ($ipn->isApi()) {

                /*
                 * If it makes it into here then the payment is complete.
                 * So do whatever you want once the completed
                 */

                // do something here
                // Payment::find($ipn->txn_id);
            }
        } catch (IpnIncompleteException $e) {
            $ipn = $e->getIpn();
            /*
             * Can do something here with the IPN model if desired.
             */
        }
    }

    public function getCallbackAddress (Request $request)
    {
        $this->validate($request, [
            'currency' => 'string|in:DGB,ETH,BTC,LTC',
        ]);

        $currency = $request->get('currency', 'DGB');

        return \Coinpayments::getCallbackAddress($currency);
    }

    

}
