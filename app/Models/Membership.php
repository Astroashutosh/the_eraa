<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;


class Membership extends Model
{
    use HasFactory;
       protected $guarded = ['id'];




 public static function membership_expired_reminder()
 {

   $plans=Membership::where(['status'=>'active'])->where('expiry_date', '<', Carbon::now())->get();  
    if($plans->count() >0 ){
        foreach ($plans as $plan)
         {
          $user_id=$plan->user_id;
           $gen=General::first();
           $now = date('Y-m-d H:i:s');   
           $data=array('status'=>'expired');
           Membership::where(['user_id'=>$plan->user_id])->update($data);
           $user=User::where('id',$user_id)->first();
           $user->status=0;
           $user->save();

           $message ='Your membership has been expired. Please activate your membership for earning more.';
             send_email($user['email'], 'Account Activated ', $user['first_name'].''.$user['last_name'], $message); 


           $reason="Your plan has been expired";           
       
        }
        return true;
        
      }else{
            $reason="Not found";

      }

      return $reason;

 }


}
