<?php

  

namespace App\Http\Controllers;

  

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Exception;

use Twilio\Rest\Client;

use App\Models\User;
  

class TwilioSMSController extends Controller

{

    /**

     * Write code on Method

     *

     * @return response()

     */

    public function index()

    {

        $receiverNumber = "+919936608965";

        $message = "This is testing from again";

  

        try {

  

            $account_sid = getenv("TWILIO_SID");

            $auth_token = getenv("TWILIO_TOKEN");

            $client = new Client($account_sid, $auth_token);

            $client->messages->create($receiverNumber, [

                'from' => '+44 7883 297896', 

                'body' => $message]);

  

            dd('SMS Sent Successfully.');

  

        } catch (Exception $e) {

            dd("Error: ". $e->getMessage());

        }

    }

    public function forget_password(Request $request){
        $request->validate([
         'country'=>'required',
         'email'=>'required',

    ]);
        $data=User::where("email",$request->email)->first();
        $country_code='+'.countryCode($request->country);
        $fp_token=uniqid();
        
        if(!empty($data)){
            if(empty($data->phone_no)){
                 $type="msg";
                $msg="You did not linked any phone number with this account.";
            }else{

                $data->fp_token=$fp_token;
                $data->save();
                $receiverNumber = $country_code.' ' .$data->phone_no;
        
                $showNumber=$country_code."-X XXX XXX".substr($data->phone_no, 7,10); 
                $url=url('forget-password/'.base64_encode($data->phone_no)."/".$fp_token);
                $message = "Indian Team please reset your password using provided link ".$url;
                try {

                    $account_sid = getenv("TWILIO_SID");
                    $auth_token = getenv("TWILIO_TOKEN");
                    $client = new Client($account_sid, $auth_token);
                    $client->messages->create($receiverNumber, [
                        'from' => '+44 7883 297896', 
                        'body' => $message]);
                    $type="msg";
                    $msg="Reset password link has been sent on your registered phone no. ".$showNumber;
                }
                catch (Exception $e) {
                $type="delmsg";

                //$msg=$e->getMessage();
                 $msg='Something went wrong, please try after some time';
                // dd("Error: ". $e->getMessage());

            }
            } 
        }else{
            $type="delmsg";
            $msg="Please check your phone number and try again";
            
        }

        return redirect()->back()->with($type, $msg );


    }
    public function forget_password_page($id,$token){
        $data['phone_no']=$id;
        $data['fp_token']=$token;

         $phone_no=base64_decode($id);
        $data=User::where("phone_no",$phone_no)->where('fp_token',$token)->first();
        if(!empty($data)){
             return view('auth.passwords.reset',$data);
        }else{
             $type="delmsg";
            $msg="Link expired! Please try again";

            return redirect('/login')->with($type,$msg);
        }
  
       
    }
    public function update_passwords(Request $request){
        $request->validate([

        'password'=>'required|min:6|max:15|confirmed',

        
    ]);
        $password=Hash::make($request->password);

        $phone_no=base64_decode($request->phone_no);


        $id=User::where('phone_no',$phone_no)->first()->id;


        $user=User::where('id',$id)->update(['password'=>$password]);
        

        $type="msg";
        $msg="Password Change Successfully";

        return redirect('/login')->with($type,$msg);

    }

}



?>