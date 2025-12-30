<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\SendsPasswordResetEmails;

use Illuminate\Http\Request;
use DB; 
use Carbon\Carbon; 
use App\Models\User; 
use Mail; 
use Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Session;

class ForgotPasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Password Reset Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling password reset emails and
    | includes a trait which assists in sending these notifications from
    | your application to your users. Feel free to explore this trait.
    |
    */

    use SendsPasswordResetEmails;



    public function submitForgetPasswordForm(Request $request)
      {
       // pr($request->all());die;
          $request->validate([
              'user_id' => 'required',
          ]);
  
         
       
         $user=User::where('username',$request->user_id)->first();

         if(!empty($user))
         {
           $token = Str::random(64);
           $email=$user->email;
          // DB::table('password_resets')->insert([
          //     'email' => $email, 
          //     'token' => $token, 
          //     'created_at' => Carbon::now()
          //   ]);  

          $user->password_reset_token= $token;
          $user->save();

             
               $vlink=route('reset_password_get',$token);
              
             $user_name=$user->first_name.' '.$user->last_name;
            $message="You have requested for reset your password for userId : ".$user->username."  <br>
                 You can reset password from bellow link: <br><br> 

                 <a href='$vlink' target='_blank'> Click here for reset password</a>  ";
send_email($email, 'Reset Password Link', $user_name, $message); 
            // Mail::send('email.forgetPassword', ['token' => $token], function($message) use($request,$email){
            //   $message->to($email);
            //   $message->subject('Reset Password');
            //   });

             return back()->with('success', 'We have send an email with  reset password link on your registered email!');  

         }else{
            
               return  back()->with('error', 'UserId does not exits in the system');
         } 
        
       
  
         
      }




    public function showResetPasswordForm($token) { 

          $user = User::where('password_reset_token',trim($token))->first();
          if(!empty($user))
          {
           return view('auth.passwords.reset', ['token' => $token,'email'=>$user->email]);
          }else{
             return redirect('/login');
          }
      }
  
      /**
       * Write code on Method
       *
       * @return response()
       */
      public function submitResetPasswordForm(Request $request)
      {
          $request->validate([             
              'password' => 'required|string|min:6|confirmed',
              'password_confirmation' => 'required'
          ]);

         
          if(empty($request->token)){
              return back()->withInput()->with('error', 'Invalid token!');
          }
  
          $user = User::where('password_reset_token',trim($request->token))->first();
          if(!empty($user))
          {
             $user->password=Hash::make($request->password);
             $user->password_reset_token=Str::random(64);
              $user->save();

                $email=$user->email;
                $user_name=$user->first_name.' '.$user->last_name;

                $message="You have reset your password for userId: $user->username successfully.  ";
                send_email($email, 'Password Changed', $user_name, $message); 
                return redirect('/login')->with('success', 'Your password has been changed!');


          }else{

             return back()->withInput()->with('error', 'Password reset token has been expired, please try again');
          }
                    
                  
          
      }


















}
